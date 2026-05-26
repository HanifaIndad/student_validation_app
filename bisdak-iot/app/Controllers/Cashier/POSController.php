<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\DamagedItemModel;
use App\Models\ProductModel;
use App\Models\ReturnItemModel;
use App\Models\ReturnModel;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;
use App\Models\ProductItemModel;

class POSController extends BaseController
{
    protected $productModel;
    protected $returnModel;
    protected $returnItemModel;
    protected $damagedItemModel;
    protected $transactionModel;
    protected $transactionItemModel;
    protected $productItemModel;

    public function __construct()
    {
        $this->productModel         = new ProductModel();
        $this->returnModel          = new ReturnModel();
        $this->returnItemModel      = new ReturnItemModel();
        $this->damagedItemModel     = new DamagedItemModel();
        $this->transactionModel     = new TransactionModel();
        $this->transactionItemModel = new TransactionItemModel();
        $this->productItemModel     = new ProductItemModel();
    }

    /**
     * Display POS interface
     */
    public function pos()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/login')->with('error', 'Unauthorized access');
        }

        try {
            $products = $this->productModel->getProductsWithCategory();
            $products = $this->attachAvailableSerials($products);

            return view('cashier/pos', [
                'activeMenu' => 'pos',
                'products'   => $products,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'POS page error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load POS system');
        }
    }

    /**
     * Process transaction with enhanced validation and error handling
     */
    public function processTransaction()
    {
        if (session()->get('role') !== 'cashier') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $requestData   = $this->request->getJSON(true);
            $cartItems     = $requestData['cart']           ?? [];
            $paymentAmount = floatval($requestData['payment_amount'] ?? 0);
            $paymentMethod = $requestData['payment_method'] ?? 'cash';
            $customerName  = trim((string) ($requestData['customer_name'] ?? ''));
            $customerType  = trim((string) ($requestData['customer_type'] ?? 'walk_in'));
            $reservationRef = trim((string) ($requestData['reservation_ref'] ?? ''));

            if ($customerName === '') {
                $customerName = 'Walk-in Customer';
            }

            if (!in_array($customerType, ['walk_in', 'reservation'], true)) {
                $customerType = 'walk_in';
            }

            $notesParts = [
                'Customer: ' . $customerName,
                'Source: ' . $customerType,
            ];
            if ($reservationRef !== '') {
                $notesParts[] = 'Reservation Ref: ' . $reservationRef;
            }
            $customerNotes = implode(' | ', $notesParts);
            $reservationRow = null;

            if ($reservationRef !== '') {
                $reservationRow = $db->table('reservations')
                    ->where('reservation_ref', $reservationRef)
                    ->get()
                    ->getRowArray();

                if (empty($reservationRow)) {
                    throw new \Exception('Reservation reference not found.');
                }

                if (in_array((string) ($reservationRow['status'] ?? ''), ['completed', 'cancelled', 'expired'], true)) {
                    throw new \Exception('This reservation is no longer valid for checkout.');
                }
            }

            if (empty($cartItems)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Cart is empty',
                ])->setStatusCode(400);
            }

            $validPaymentMethods = ['cash', 'card', 'gcash', 'maya', 'bank_transfer'];
            if (!in_array($paymentMethod, $validPaymentMethods)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Invalid payment method',
                ])->setStatusCode(400);
            }

            $subtotalAmount = 0;
            $totalItems    = 0;
            $validatedCart = [];

            foreach ($cartItems as $item) {
                if (!isset($item['product_id'], $item['quantity'], $item['price'])) {
                    throw new \Exception('Invalid cart item data');
                }

                $productId = intval($item['product_id']);
                $quantity  = intval($item['quantity']);
                $price     = floatval($item['price']);

                if ($quantity <= 0) {
                    throw new \Exception('Invalid quantity for product ID: ' . $productId);
                }

                $product = $this->productModel->find($productId);

                if (!$product) {
                    throw new \Exception('Product not found: ID ' . $productId);
                }

                $availableStock = !empty($reservationRow)
                    ? $this->productItemModel->countReservedByReservation((int) $reservationRow['reservation_id'], $productId)
                    : $this->productItemModel->getInStockCount($productId);

                if ($availableStock < $quantity) {
                    throw new \Exception(
                        'Insufficient stock for ' . $product['item_name'] .
                            '. Available: ' . $availableStock
                    );
                }

                if (abs($price - floatval($product['price'])) > 0.01) {
                    throw new \Exception(
                        'Price mismatch for ' . $product['item_name'] .
                            '. Please refresh and try again.'
                    );
                }

                $subtotal      = $price * $quantity;
                $subtotalAmount += $subtotal;
                $totalItems  += $quantity;

                $validatedCart[] = [
                    'product_id'      => $productId,
                    'product_name'    => $product['item_name'],
                    'quantity'        => $quantity,
                    'price'           => $price,
                    'subtotal'        => $subtotal,
                    'current_stock'   => $availableStock,
                    'low_stock_alert' => $product['low_stock_alert'] ?? 10,
                ];
            }

            $taxRate = 0.12;
            $taxAmount = round($subtotalAmount * $taxRate, 2);
            $totalAmount = round($subtotalAmount + $taxAmount, 2);

            $requiredAmount = $totalAmount;
            if (
                !empty($reservationRow) &&
                strtolower((string) ($reservationRow['payment_option'] ?? '')) === 'partial'
            ) {
                $partialPaid = round($totalAmount * 0.40, 2);
                $requiredAmount = round($totalAmount - $partialPaid, 2);
            }

            if ($paymentAmount < $requiredAmount) {
                return $this->response->setJSON([
                    'status'          => 'error',
                    'message'         => 'Insufficient payment amount',
                    'required_amount' => $requiredAmount,
                    'provided_amount' => $paymentAmount,
                ])->setStatusCode(400);
            }

            $changeAmount   = round($paymentAmount - $requiredAmount, 2);
            $transactionRef = $this->generateTransactionRef();

            $transactionData = [
                'transaction_ref' => $transactionRef,
                'user_id'         => session()->get('user_id'),
                'cashier_name'    => session()->get('full_name'),
                'total_amount'    => $totalAmount,
                'payment_amount'  => $paymentAmount,
                'change_amount'   => $changeAmount,
                'payment_method'  => $paymentMethod,
                'total_items'     => $totalItems,
                'transaction_date' => date('Y-m-d H:i:s'),
                'status'          => 'completed',
                'notes'           => $customerNotes,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];

            $transactionId = $this->transactionModel->insert($transactionData);

            if (!$transactionId) {
                throw new \Exception('Failed to create transaction record');
            }

            $receiptSoldItems = [];

            foreach ($validatedCart as $item) {
                $itemData = [
                    'transaction_id' => $transactionId,
                    'product_id'     => $item['product_id'],
                    'product_name'   => $item['product_name'],
                    'quantity'       => $item['quantity'],
                    'unit_price'     => $item['price'],
                    'subtotal'       => $item['subtotal'],
                ];

                $transactionItemId = $this->transactionItemModel->insert($itemData, true);
                if (!$transactionItemId) {
                    throw new \Exception('Failed to record transaction item: ' . $item['product_name']);
                }

                $soldSerials = !empty($reservationRow)
                    ? $this->productItemModel->sellReservedItems(
                        (int) $reservationRow['reservation_id'],
                        (int) $item['product_id'],
                        (int) $item['quantity'],
                        (int) $transactionId
                    )
                    : $this->productItemModel->sellInStockItems(
                        (int) $item['product_id'],
                        (int) $item['quantity'],
                        (int) $transactionId
                    );

                $this->transactionItemModel->update((int) $transactionItemId, [
                    'serial_numbers' => json_encode($soldSerials, JSON_UNESCAPED_SLASHES),
                ]);

                $receiptSoldItems[] = [
                    'product_id' => (int) $item['product_id'],
                    'product_name' => (string) $item['product_name'],
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (float) $item['price'],
                    'subtotal' => (float) $item['subtotal'],
                    'serial_numbers' => array_values(array_filter(array_map(
                        static fn($serial): string => trim((string) $serial),
                        (array) $soldSerials
                    ), static fn(string $serial): bool => $serial !== '')),
                ];

                if ($db->tableExists('product_stock_batches')) {
                    $this->applyFifoStockOut(
                        $db,
                        (int) $item['product_id'],
                        (int) $item['quantity'],
                        (int) $item['current_stock'],
                        (string) $item['product_name']
                    );
                }

                $this->productItemModel->syncProductStock((int) $item['product_id']);
            }

            if (
                !empty($reservationRow) &&
                in_array(strtolower((string) ($reservationRow['payment_option'] ?? '')), ['full', 'fullpayment', 'partial'], true)
            ) {
                $reservationUpdate = $db->table('reservations')
                    ->where('reservation_id', (int) $reservationRow['reservation_id'])
                    ->update([
                        'status' => 'completed',
                        'processed_by' => (int) session()->get('user_id'),
                        'processed_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                if ($reservationUpdate === false) {
                    throw new \Exception('Failed to complete reservation status');
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            log_message('info', "Transaction completed: {$transactionRef} by " .
                session()->get('full_name') . " | Total: ₱{$totalAmount}");

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Transaction completed successfully',
                'data'    => [
                    'transaction_ref'  => $transactionRef,
                    'transaction_id'   => $transactionId,
                    'subtotal_amount'  => number_format($subtotalAmount, 2, '.', ''),
                    'tax_amount'       => number_format($taxAmount, 2, '.', ''),
                    'total_amount'     => number_format($totalAmount,  2, '.', ''),
                    'payment_amount'   => number_format($paymentAmount, 2, '.', ''),
                    'change_amount'    => number_format($changeAmount,  2, '.', ''),
                    'total_items'      => $totalItems,
                    'payment_method'   => $paymentMethod,
                    'transaction_date' => date('Y-m-d H:i:s'),
                    'customer_name'    => $customerName,
                    'customer_type'    => $customerType,
                    'reservation_ref'  => $reservationRef,
                    'sold_items'       => $receiptSoldItems,
                ],
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Transaction processing error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ])->setStatusCode(500);
        }
    }

    /**
     * Generate unique transaction reference
     */
    private function generateTransactionRef(): string
    {
        $year = date('Y');
        $db = \Config\Database::connect();

        // Start from the latest TXN-YYYY-#### reference for the current year.
        $latest = $db->table('transactions')
            ->select('transaction_ref')
            ->like('transaction_ref', "TXN-{$year}-", 'after')
            ->orderBy('transaction_id', 'DESC')
            ->get(1)
            ->getRowArray();

        $nextNumber = 1;
        if (!empty($latest['transaction_ref']) && preg_match('/^TXN-' . $year . '-(\d+)$/', $latest['transaction_ref'], $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $ref = sprintf('TXN-%s-%04d', $year, $nextNumber);
            $exists = $this->transactionModel->where('transaction_ref', $ref)->first();
            $nextNumber++;
        } while ($exists);

        return $ref;
    }

    /**
     * Determine stock level and status for a product update.
     */
    private function buildStockUpdate(int $newStock, int $lowStockAlert = 10): array
    {
        $update = ['stock' => $newStock];

        if ($newStock <= 0) {
            $update['status'] = 'out_of_stock';
        } elseif ($newStock <= $lowStockAlert) {
            $update['status'] = 'low_stock';
        } else {
            $update['status'] = 'in_stock';
        }

        return $update;
    }

    private function applyFifoStockOut($db, int $productId, int $quantity, int $currentStock, string $productName): void
    {
        if ($quantity <= 0) {
            return;
        }

        $this->ensureFifoBatchesInitialized($db, $productId, $currentStock);

        $batches = $db->table('product_stock_batches')
            ->select('id, quantity_remaining')
            ->where('product_id', $productId)
            ->where('quantity_remaining >', 0)
            ->orderBy('CASE WHEN expiry_date IS NULL THEN 1 ELSE 0 END', '', false)
            ->orderBy('expiry_date', 'ASC')
            ->orderBy('received_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $remaining = $quantity;

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $available = (int) ($batch['quantity_remaining'] ?? 0);
            if ($available <= 0) {
                continue;
            }

            $toConsume = min($remaining, $available);
            $updatedRemaining = $available - $toConsume;

            $db->table('product_stock_batches')
                ->where('id', (int) $batch['id'])
                ->update([
                    'quantity_remaining' => $updatedRemaining,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            $remaining -= $toConsume;
        }

        if ($remaining > 0) {
            throw new \Exception('FIFO stock mismatch for ' . $productName . '. Please restock or re-sync stock batches.');
        }
    }

    private function ensureFifoBatchesInitialized($db, int $productId, int $currentStock): void
    {
        if ($currentStock <= 0) {
            return;
        }

        $existing = $db->table('product_stock_batches')
            ->where('product_id', $productId)
            ->where('quantity_remaining >', 0)
            ->countAllResults();

        if ($existing > 0) {
            return;
        }

        $expiryDate = $this->resolveProductExpiryDate($db, $productId);
        $now = date('Y-m-d H:i:s');

        $db->table('product_stock_batches')->insert([
            'product_id' => $productId,
            'source_type' => 'bootstrap',
            'source_ref' => null,
            'expiry_date' => $expiryDate,
            'initial_quantity' => $currentStock,
            'quantity_remaining' => $currentStock,
            'received_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function resolveProductExpiryDate($db, int $productId): ?string
    {
        if ($db->tableExists('eliquid_details')) {
            $eliquid = $db->table('eliquid_details')
                ->select('expiry_date')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($eliquid['expiry_date'])) {
                return (string) $eliquid['expiry_date'];
            }
        }

        if ($db->tableExists('disposable_details')) {
            $disposable = $db->table('disposable_details')
                ->select('expiry_date')
                ->where('product_id', $productId)
                ->where('expiry_date IS NOT NULL', null, false)
                ->where("expiry_date != ''", null, false)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($disposable['expiry_date'])) {
                return (string) $disposable['expiry_date'];
            }
        }

        return null;
    }

    /**
     * Get a single transaction by ID (AJAX)
     * Route: GET cashier/transaction/(:num)
     */
    public function getTransaction($transactionId)
    {
        if (!in_array(session()->get('role'), ['cashier', 'admin'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        try {
            $transaction = $this->transactionModel->getTransactionWithItems($transactionId);

            if (!$transaction) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Transaction not found',
                ])->setStatusCode(404);
            }

            // Check which items have already been reported as damage
            $db = \Config\Database::connect();
            $damagedItems = $db->table('return_items ri')
                ->select('ri.transaction_item_id, COALESCE(SUM(ri.quantity), 0) AS total_damaged')
                ->join('returns r', 'r.return_id = ri.return_id', 'inner')
                ->where('r.transaction_id', $transactionId)
                ->where('r.type', 'damaged')
                ->groupBy('ri.transaction_item_id')
                ->get()
                ->getResultArray();

            $damagedTotals = [];
            foreach ($damagedItems as $damagedItem) {
                $damagedTotals[(int) ($damagedItem['transaction_item_id'] ?? 0)] = (int) ($damagedItem['total_damaged'] ?? 0);
            }

            // Add damage flags and quantities to each item
            $items = $transaction['items'] ?? [];
            foreach ($items as &$item) {
                $transactionItemId = (int) ($item['item_id'] ?? 0);
                $originalQuantity = max(0, (int) ($item['quantity'] ?? 0));
                $alreadyDamagedQty = max(0, (int) ($damagedTotals[$transactionItemId] ?? 0));
                $alreadyDamagedQty = min($alreadyDamagedQty, $originalQuantity);
                $remainingDamagedQty = max(0, $originalQuantity - $alreadyDamagedQty);

                $item['already_damaged_qty'] = $alreadyDamagedQty;
                $item['remaining_damaged_qty'] = $remainingDamagedQty;
                $item['is_already_damaged'] = $remainingDamagedQty <= 0;
            }
            unset($item);

            return $this->response->setJSON([
                'status'      => 'success',
                'transaction' => [
                    'transaction_id'   => $transaction['transaction_id'],
                    'transaction_ref'  => $transaction['transaction_ref'],
                    'transaction_date' => $transaction['transaction_date'] ?? $transaction['created_at'],
                    'total_amount'     => $transaction['total_amount'],
                    'total_items'      => $transaction['total_items'],
                    'status'           => $transaction['status'],
                    'items'            => $items,
                ],
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'getTransaction error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to retrieve transaction',
            ])->setStatusCode(500);
        }
    }

    /**
     * Void/cancel a transaction
     * Route: POST cashier/transaction/void
     */
    public function voidTransaction()
    {
        if (!in_array(session()->get('role'), ['cashier', 'admin'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        $transactionId = $this->request->getPost('transaction_id');

        $voidNote = $this->request->getPost('notes') ?: 'No reason provided';

        if (!$transactionId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Transaction ID is required',
            ])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $transaction = $this->transactionModel->find($transactionId);

            if (!$transaction) {
                throw new \Exception('Transaction not found');
            }

            if ($transaction['status'] === 'voided') {
                throw new \Exception('Transaction is already voided');
            }

            $voidedAt   = date('Y-m-d H:i:s');
            $reportedBy = session()->get('user_id');

            $this->transactionModel->update($transactionId, [
                'status'     => 'voided',
                'notes'      => $voidNote,
                'voided_by'  => $reportedBy,
                'voided_at'  => $voidedAt,
                'updated_at' => $voidedAt,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Failed to void transaction');
            }

            log_message(
                'info',
                "Transaction {$transaction['transaction_ref']} voided by " .
                    session()->get('full_name') . " | Reason: {$voidNote}"
            );

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Transaction voided successfully',
                'data'    => [
                    'transaction_ref'     => $transaction['transaction_ref'],
                    'voided_by_name'      => session()->get('full_name') ?? session()->get('username') ?? '-',
                    'voided_at'           => $voidedAt,
                ],
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Void transaction error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ])->setStatusCode(500);
        }
    }

    /**
     * Process a damaged product return.
     * Route: POST cashier/transaction/return-damaged
     */
    public function processDamagedReturn()
    {
        if (!in_array(session()->get('role'), ['cashier', 'admin'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized access',
            ])->setStatusCode(401);
        }

        $transactionId = (int) ($this->request->getPost('transaction_id') ?? 0);
        $action = 'discard';
        $notes = trim((string) ($this->request->getPost('notes') ?? ''));
        $itemsJson = (string) ($this->request->getPost('items') ?? '');
        $itemsPayload = json_decode($itemsJson, true);

        if ($transactionId <= 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Transaction ID is required',
            ])->setStatusCode(400);
        }

        if (!is_array($itemsPayload) || empty($itemsPayload)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'At least one damaged item is required',
            ])->setStatusCode(400);
        }

        $transaction = $this->transactionModel->getTransactionWithItems($transactionId);

        if (!$transaction) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Transaction not found',
            ])->setStatusCode(404);
        }

        if (($transaction['status'] ?? '') !== 'completed') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Only completed transactions can be returned',
            ])->setStatusCode(422);
        }

        $originalItems = [];
        foreach (($transaction['items'] ?? []) as $item) {
            $originalItems[(int) $item['item_id']] = $item;
        }

        $selectedTransactionItemIds = [];
        foreach ($itemsPayload as $payloadItem) {
            $transactionItemId = (int) ($payloadItem['transaction_item_id'] ?? 0);
            if ($transactionItemId > 0) {
                $selectedTransactionItemIds[] = $transactionItemId;
            }
        }

        $selectedTransactionItemIds = array_values(array_unique($selectedTransactionItemIds));

        $existingTotals = [];
        if (!empty($selectedTransactionItemIds)) {
            $existingRows = $this->returnItemModel
                ->select('transaction_item_id, COALESCE(SUM(quantity), 0) AS total_returned')
                ->whereIn('transaction_item_id', $selectedTransactionItemIds)
                ->groupBy('transaction_item_id')
                ->findAll();

            foreach ($existingRows as $row) {
                $existingTotals[(int) $row['transaction_item_id']] = (int) $row['total_returned'];
            }
        }

        $validatedItems = [];
        foreach ($itemsPayload as $payloadItem) {
            $transactionItemId = (int) ($payloadItem['transaction_item_id'] ?? 0);
            $quantity = (int) ($payloadItem['quantity'] ?? 0);

            if ($transactionItemId <= 0 || !isset($originalItems[$transactionItemId])) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Invalid transaction item selected',
                ])->setStatusCode(400);
            }

            if ($quantity <= 0) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Return quantity must be greater than zero',
                ])->setStatusCode(400);
            }

            $originalQuantity = (int) ($originalItems[$transactionItemId]['quantity'] ?? 0);
            $alreadyReturned = (int) ($existingTotals[$transactionItemId] ?? 0);
            $remainingQuantity = $originalQuantity - $alreadyReturned;

            if ($quantity > $remainingQuantity) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => sprintf(
                        'Return quantity for item %d exceeds remaining quantity (%d)',
                        $transactionItemId,
                        $remainingQuantity
                    ),
                ])->setStatusCode(422);
            }

            $productId = (int) ($originalItems[$transactionItemId]['product_id'] ?? 0);
            $resolution = 'disposed';

            $validatedItems[] = [
                'transaction_item_id' => $transactionItemId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'resolution' => $resolution,
            ];
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $returnRef = $this->generateReturnRef();
            $processedAt = date('Y-m-d H:i:s');
            $processedBy = (int) session()->get('user_id');

            $returnId = $this->returnModel->insert([
                'return_ref' => $returnRef,
                'transaction_id' => $transactionId,
                'user_id' => $processedBy,
                'type' => 'damaged',
                'action' => $action,
                'notes' => $notes !== '' ? $notes : null,
                'created_at' => $processedAt,
                'updated_at' => $processedAt,
            ]);

            if (!$returnId) {
                throw new \Exception('Failed to create damaged return record');
            }

            foreach ($validatedItems as $item) {
                $returnItemId = $this->returnItemModel->insert([
                    'return_id' => $returnId,
                    'transaction_item_id' => $item['transaction_item_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'condition' => 'damaged',
                    'resolution' => $item['resolution'],
                    'created_at' => $processedAt,
                ]);

                if (!$returnItemId) {
                    throw new \Exception('Failed to save damaged return item');
                }

                $damagedItemId = $this->damagedItemModel->insert([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'source' => 'return',
                    'notes' => sprintf(
                        'Return %s | Txn %s | Item %d',
                        $returnRef,
                        $transaction['transaction_ref'] ?? '-',
                        $item['transaction_item_id']
                    ),
                    'created_at' => $processedAt,
                ]);

                if (!$damagedItemId) {
                    throw new \Exception('Failed to track damaged inventory');
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Failed to commit damaged return transaction');
            }

            log_message(
                'info',
                sprintf(
                    'Damaged return %s processed by %s | Transaction: %s | Action: %s',
                    $returnRef,
                    session()->get('full_name') ?? session()->get('username') ?? 'Unknown',
                    $transaction['transaction_ref'] ?? '-',
                    $action
                )
            );

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Damaged return processed successfully',
                'data' => [
                    'return_ref' => $returnRef,
                    'transaction_ref' => $transaction['transaction_ref'] ?? '-',
                    'processed_by_name' => session()->get('full_name') ?? session()->get('username') ?? '-',
                    'processed_at' => $processedAt,
                    'action' => $action,
                    'total_items' => count($validatedItems),
                ],
            ])->setStatusCode(200);
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Damaged return error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $e->getMessage(),
            ])->setStatusCode(500);
        }
    }

    /**
     * Generate unique damaged return reference.
     */
    private function generateReturnRef(): string
    {
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        $ref = "RET-{$date}-{$random}";

        $exists = $this->returnModel->where('return_ref', $ref)->first();

        if ($exists) {
            return $this->generateReturnRef();
        }

        return $ref;
    }

    /**
     * Return all active products as JSON
     * Route: GET cashier/products
     */
    public function getProducts()
    {
        if (session()->get('role') !== 'cashier') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized',
            ])->setStatusCode(401);
        }

        try {
            $products = $this->productModel->getProductsWithCategory();
            $products = $this->attachAvailableSerials($products);

            return $this->response->setJSON([
                'status'   => 'success',
                'products' => $products,
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'getProducts error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to load products',
            ])->setStatusCode(500);
        }
    }

    /**
     * Get product by ID
     * Route: GET cashier/product/(:num)
     */
    public function getProduct($productId)
    {
        try {
            $product = $this->productModel
                ->select('products.*, categories.category_name')
                ->join('categories', 'categories.category_id = products.category_id', 'left')
                ->find($productId);

            if (!$product) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Product not found',
                ])->setStatusCode(404);
            }

            $product = $this->attachAvailableSerials([$product])[0] ?? $product;

            return $this->response->setJSON([
                'status'  => 'success',
                'product' => $product,
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Get product error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to retrieve product',
            ])->setStatusCode(500);
        }
    }

    /**
     * Get today's transaction history for current cashier
     * Route: GET cashier/transactions
     */
    public function getTransactionHistory()
    {
        try {
            $transactions = $this->transactionModel
                ->where('user_id', session()->get('user_id'))
                ->where('DATE(transaction_date)', date('Y-m-d'))
                ->orderBy('transaction_date', 'DESC')
                ->findAll();

            return $this->response->setJSON([
                'status'       => 'success',
                'count'        => count($transactions),
                'transactions' => $transactions,
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Get transaction history error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to retrieve transaction history',
            ])->setStatusCode(500);
        }
    }

    private function attachAvailableSerials(array $products, int $maxSerialsPerProduct = 30): array
    {
        if (empty($products)) {
            return $products;
        }

        $productIds = [];
        foreach ($products as $product) {
            $productId = (int) ($product['product_id'] ?? 0);
            if ($productId > 0) {
                $productIds[$productId] = true;
            }
        }

        if (empty($productIds)) {
            return $products;
        }

        $serialsByProduct = [];

        try {
            $db = \Config\Database::connect();

            if ($db->tableExists('product_items')) {
                $rows = $db->table('product_items')
                    ->select('product_id, serial_number')
                    ->whereIn('product_id', array_keys($productIds))
                    ->where('status', 'in_stock')
                    ->where('serial_number IS NOT NULL', null, false)
                    ->where('serial_number <>', '')
                    ->orderBy('product_id', 'ASC')
                    ->orderBy('product_item_id', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    $productId = (int) ($row['product_id'] ?? 0);
                    $serial = trim((string) ($row['serial_number'] ?? ''));

                    if ($productId <= 0 || $serial === '') {
                        continue;
                    }

                    if (!isset($serialsByProduct[$productId])) {
                        $serialsByProduct[$productId] = [];
                    }

                    if (count($serialsByProduct[$productId]) >= $maxSerialsPerProduct) {
                        continue;
                    }

                    $serialsByProduct[$productId][] = $serial;
                }
            }
        } catch (\Throwable $e) {
            // Keep POS usable even if serial preview lookup fails.
        }

        foreach ($products as &$product) {
            $productId = (int) ($product['product_id'] ?? 0);
            $serials = $serialsByProduct[$productId] ?? [];
            $product['available_serials'] = $serials;
            $product['next_serial'] = $serials[0] ?? null;
        }
        unset($product);

        return $products;
    }
}
