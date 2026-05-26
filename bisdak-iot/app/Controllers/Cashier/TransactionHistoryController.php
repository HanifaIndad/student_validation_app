<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;

class TransactionHistoryController extends BaseController
{
    protected TransactionModel $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function transactionshistory()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/login');
        }

        $search    = $this->request->getGet('search') ?? '';
        $fromDate  = $this->request->getGet('from_date') ?? '';
        $toDate    = $this->request->getGet('to_date') ?? '';
        $perPage   = 10;
        $page      = (int) ($this->request->getGet('page') ?? 1);
        $offset    = ($page - 1) * $perPage;

        $builder = $this->transactionModel->builder();
        $builder->select('transactions.*, 
             COALESCE(SUM(ti.quantity), 0) - COALESCE(SUM(CASE WHEN ri.condition = "damaged" THEN ri.quantity ELSE 0 END), 0) AS adjusted_total_items,
                 COALESCE(NULLIF(CONCAT(ad.first_name, " ", ad.last_name), " "), NULLIF(CONCAT(sd.first_name, " ", sd.last_name), " "), NULLIF(CONCAT(cd.first_name, " ", cd.last_name), " "), u.username) AS voided_by_name')
            ->join('users u', 'u.id = transactions.voided_by', 'left')
            ->join('admin_details ad', 'ad.user_id = u.id', 'left')
            ->join('staff_details sd', 'sd.user_id = u.id', 'left')
            ->join('customer_details cd', 'cd.user_id = u.id', 'left')
            ->join('transaction_items ti', 'ti.transaction_id = transactions.transaction_id', 'LEFT')
            ->join('return_items ri', 'ri.transaction_item_id = ti.item_id', 'LEFT')
            ->groupBy('transactions.transaction_id')
            // Exclude transactions that have damage reports
            ->whereNotIn('transactions.transaction_id', function($query) {
                $query->select('transaction_id')
                    ->from('returns')
                    ->where('type', 'damaged');
            });

        // Search across ref, cashier name, and date
        if (!empty($search)) {
            $builder->groupStart()
                ->like('transaction_ref', $search)
                ->orLike('cashier_name', $search)
                ->orLike('transaction_date', $search)
                ->groupEnd();
        }

        // Date range filter
        if (!empty($fromDate)) {
            $builder->where('DATE(transactions.transaction_date) >=', $fromDate);
        }
        if (!empty($toDate)) {
            $builder->where('DATE(transactions.transaction_date) <=', $toDate);
        }

        // Total count for pagination
        $totalBuilder = clone $builder;
        $total        = $totalBuilder->countAllResults(false);

        // Fetch paginated results
        $transactions = $builder
            ->orderBy('transaction_date', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        foreach ($transactions as &$transaction) {
            $transaction['total_items'] = max(0, (int) ($transaction['adjusted_total_items'] ?? $transaction['total_items'] ?? 0));
        }
        unset($transaction);

        $totalPages = (int) ceil($total / $perPage);

        // ── Damage reports for cashier ───────────────────────────
        $db = \Config\Database::connect();
        $damageReports = $db->table('transactions t')
            ->select([
                'return_items.id AS damage_id',
                'returns.return_ref',
                'returns.created_at AS reported_at',
                'products.item_name AS product_name',
                'return_items.quantity AS qty_damaged',
                'returns.notes AS reason',
                'return_items.resolution AS status',
                'products.item_image',
                'products.barcode',
                'categories.category_name',
                'COALESCE(NULLIF(CONCAT(sd.first_name, " ", sd.last_name), " "), NULLIF(CONCAT(ad.first_name, " ", ad.last_name), " "), u.username, "Unknown") AS reported_by_name',
            ])
            ->join('returns', 'returns.transaction_id = t.transaction_id', 'inner')
            ->join('return_items', 'return_items.return_id = returns.return_id', 'inner')
            ->join('products', 'products.product_id = return_items.product_id', 'left')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->join('users u', 'u.id = returns.user_id', 'left')
            ->join('staff_details sd', 'sd.user_id = u.id', 'left')
            ->join('admin_details ad', 'ad.user_id = u.id', 'left')
            ->where('returns.type', 'damaged')
            ->where('u.id', session()->get('user_id'))
            ->orderBy('returns.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('cashier/Transaction-History', [
            'activeMenu'    => 'transactions_history',
            'transactions'  => $transactions,
            'damageReports' => $damageReports,
            'search'        => $search,
            'fromDate'      => $fromDate,
            'toDate'        => $toDate,
            'currentPage'   => $page,
            'totalPages'    => $totalPages,
            'total'         => $total,
            'perPage'       => $perPage,
        ]);
    }

    /**
     * AJAX: return a single transaction + its items as JSON for the receipt modal.
     */
    public function receipt(int $transactionId)
    {
        if (session()->get('role') !== 'cashier') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Unauthorized']);
        }

        $transaction = $this->transactionModel->getTransactionWithItems($transactionId);

        if (!$transaction) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Transaction not found']);
        }

        $subtotal = 0.0;
        foreach (($transaction['items'] ?? []) as $item) {
            $lineSubtotal = (float) ($item['subtotal'] ?? ((float) ($item['unit_price'] ?? $item['price'] ?? 0) * (float) ($item['quantity'] ?? 0)));
            $subtotal += $lineSubtotal;
        }

        $total = (float) ($transaction['total_amount'] ?? 0);
        $tax = max(0, $total - $subtotal);

        $transaction['subtotal_amount'] = number_format($subtotal, 2, '.', '');
        $transaction['tax_amount'] = number_format($tax, 2, '.', '');

        $reservationRef = null;
        $notes = (string) ($transaction['notes'] ?? '');
        if (preg_match('/Reservation Ref:\s*([A-Za-z0-9\-]+)/i', $notes, $matches) === 1) {
            $reservationRef = trim((string) ($matches[1] ?? ''));
        }

        $transaction['reservation_ref'] = $reservationRef;
        $transaction['reservation_payment_option'] = null;
        $transaction['is_partial_reservation'] = false;
        $transaction['partial_paid_at'] = null;
        $transaction['partial_paid_amount'] = null;
        $transaction['remaining_balance'] = null;

        if ($reservationRef !== null && $reservationRef !== '') {
            $db = \Config\Database::connect();
            $reservationRow = $db->table('reservations')
                ->select('reservation_ref, payment_option, total_amount, created_at')
                ->where('reservation_ref', $reservationRef)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (!empty($reservationRow)) {
                $paymentOption = strtolower((string) ($reservationRow['payment_option'] ?? ''));
                $transaction['reservation_payment_option'] = $paymentOption;

                if ($paymentOption === 'partial') {
                    $reservationTotal = (float) ($reservationRow['total_amount'] ?? $transaction['total_amount'] ?? 0);
                    $partialPaid = round($reservationTotal * 0.40, 2);
                    $remainingBalance = max(0, round($reservationTotal - $partialPaid, 2));

                    $transaction['is_partial_reservation'] = true;
                    $transaction['partial_paid_at'] = $reservationRow['created_at'] ?? null;
                    $transaction['partial_paid_amount'] = number_format($partialPaid, 2, '.', '');
                    $transaction['remaining_balance'] = number_format($remainingBalance, 2, '.', '');
                }
            }
        }

        return $this->response->setJSON($transaction);
    }
}
