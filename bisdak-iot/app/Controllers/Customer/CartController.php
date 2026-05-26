<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\ProductItemModel;

class CartController extends BaseController
{
    /**
     * AJAX: Add a product to the session cart.
     */
    public function addToCart()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $color     = trim((string) ($this->request->getPost('color') ?? ''));
        $flavor    = trim((string) ($this->request->getPost('flavor') ?? ''));
        $nicotine  = trim((string) ($this->request->getPost('nicotine') ?? ''));

        if ($productId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid product.']);
        }

        $product = model(ProductModel::class)->find($productId);

        if (! $product || $product['status'] === 'out_of_stock') {
            return $this->response->setJSON(['success' => false, 'message' => 'Product is not available.']);
        }

        $resolvedImage = $this->resolveCartImage($productId, $color, $flavor, (string) ($product['item_image'] ?? ''));
        $cartKey = $this->buildCartKey($productId, $color, $flavor, $nicotine);

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['qty'] = min($cart[$cartKey]['qty'] + $qty, (int) $product['stock']);
            if ($color !== '') {
                $cart[$cartKey]['selected_color'] = $color;
            }
            if ($flavor !== '') {
                $cart[$cartKey]['selected_flavor'] = $flavor;
            }
            if ($nicotine !== '') {
                $cart[$cartKey]['selected_nicotine'] = $nicotine;
            }
            if ($resolvedImage !== '') {
                $cart[$cartKey]['image'] = $resolvedImage;
            }
        } else {
            $cart[$cartKey] = [
                'cart_key'   => $cartKey,
                'product_id' => (int) $product['product_id'],
                'name'       => $product['item_name'],
                'price'      => (float) $product['price'],
                'image'      => $resolvedImage,
                'qty'        => min($qty, (int) $product['stock']),
                'selected_color'  => $color,
                'selected_flavor' => $flavor,
                'selected_nicotine' => $nicotine,
            ];
        }

        session()->set('cart', $cart);

        $cartCount = array_sum(array_column($cart, 'qty'));

        return $this->response->setJSON([
            'success'    => true,
            'message'    => esc($product['item_name']) . ' added to cart.',
            'cart_count' => $cartCount,
        ]);
    }

    private function resolveCartImage(int $productId, string $color, string $flavor, string $fallback): string
    {
        $images = (new ProductImageModel())->getImagesByProduct($productId);
        if (empty($images)) {
            return $fallback;
        }

        $colorNorm = $this->normalizeVariantToken($color);
        $flavorNorm = $this->normalizeVariantToken($flavor);

        foreach ($images as $img) {
            $filenameNorm = $this->normalizeVariantToken($img['image_filename'] ?? '');
            if ($filenameNorm === '') {
                continue;
            }

            if ($colorNorm !== '' && (str_contains($filenameNorm, $colorNorm) || str_contains($colorNorm, $filenameNorm))) {
                return (string) $img['image_filename'];
            }

            if ($flavorNorm !== '' && (str_contains($filenameNorm, $flavorNorm) || str_contains($flavorNorm, $filenameNorm))) {
                return (string) $img['image_filename'];
            }
        }

        return $fallback !== '' ? $fallback : (string) ($images[0]['image_filename'] ?? '');
    }

    private function normalizeVariantToken(string $value): string
    {
        $v = strtolower(pathinfo(trim($value), PATHINFO_FILENAME));
        $v = preg_replace('/[^a-z0-9]+/i', ' ', $v);
        return trim((string) $v);
    }

    private function buildCartKey(int $productId, string $color, string $flavor, string $nicotine): string
    {
        $seed = implode('|', [
            $productId,
            $this->normalizeVariantToken($color),
            $this->normalizeVariantToken($flavor),
            $this->normalizeVariantToken($nicotine),
        ]);

        return 'p' . $productId . '_' . substr(md5($seed), 0, 12);
    }

    /**
     * Display the cart page.
     */
    public function viewCart(): string
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('customer/cart', [
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    /**
     * AJAX: Return cart contents as JSON (for the drawer).
     */
    public function getCartData()
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $cartCount = array_sum(array_column($cart, 'qty'));

        return $this->response->setJSON([
            'cart'       => $cart,
            'total'      => number_format($total, 2),
            'cart_count' => $cartCount,
        ]);
    }

    /**
     * AJAX: Remove a single item from the cart.
     */
    public function removeItem()
    {
        $cartKey = trim((string) ($this->request->getPost('cart_key') ?? $this->request->getPost('product_id') ?? ''));
        $cart    = session()->get('cart') ?? [];

        unset($cart[$cartKey]);
        session()->set('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $cartCount = array_sum(array_column($cart, 'qty'));

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'    => true,
                'cart_count' => $cartCount,
                'total'      => number_format($total, 2),
            ]);
        }

        return redirect()->to('cart');
    }

    /**
     * AJAX: Update the quantity of a cart item.
     */
    public function updateQty()
    {
        $cartKey = trim((string) ($this->request->getPost('cart_key') ?? $this->request->getPost('product_id') ?? ''));
        $qty     = (int) $this->request->getPost('qty');
        $cart    = session()->get('cart') ?? [];

        if ($qty <= 0) {
            unset($cart[$cartKey]);
        } elseif (isset($cart[$cartKey])) {
            $itemProductId = (int) ($cart[$cartKey]['product_id'] ?? 0);
            $product = model(ProductModel::class)->find($itemProductId);
            if ($product) {
                $cart[$cartKey]['qty'] = min($qty, (int) $product['stock']);
            }
        }

        session()->set('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $cartCount = array_sum(array_column($cart, 'qty'));

        return $this->response->setJSON([
            'success'    => true,
            'cart_count' => $cartCount,
            'total'      => number_format($total, 2),
        ]);
    }

    /**
     * Clear the entire cart.
     */
    public function clear()
    {
        session()->remove('cart');

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'cart_count' => 0]);
        }

        return redirect()->to('cart');
    }
    /**
     * Reserve the current cart items (requires customer login).
     * Persists to database and shows confirmation.
     */
    public function reserve()
    {
        $paymentOption = strtolower((string) ($this->request->getPost('payment_option') ?? $this->request->getGet('payment_option')));
        if (!in_array($paymentOption, ['partial', 'full'], true)) {
            $paymentOption = 'full';
        }

        $paymentLabel = $paymentOption === 'partial' ? 'Partial Pay' : 'Full Payment';
        $paymentReference = '';
        $paymentAmount = null;
        $receiptRelativePath = '';
        $pickupAt = null;

        // Must be logged in as a customer
        if (session()->get('role') !== 'customer') {
            session()->set('redirect_after_login', base_url('cart/reserve?payment_option=' . $paymentOption));
            return redirect()->to(base_url('login'))->with('info', 'Please log in to reserve items.');
        }

        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to(base_url('cart'))->with('error', 'Your cart is empty.');
        }

        $subTotalAmount = 0;
        $totalItems  = 0;
        foreach ($cart as $item) {
            $subTotalAmount += $item['price'] * $item['qty'];
            $totalItems  += $item['qty'];
        }

        $vatAmount = round($subTotalAmount * 0.12, 2);
        $totalAmount = round($subTotalAmount + $vatAmount, 2);

        $requiredPaymentAmount = $paymentOption === 'partial'
            ? round($totalAmount * 0.40, 2)
            : round($totalAmount, 2);

        $paymentReference = null;
        $receiptRelativePath = null;
        $pickupAt = null;

        // If submitted from GCash form, require reference and receipt proof.
        if (strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'payment_option'    => 'required|in_list[partial,full]',
                'payment_reference' => 'required|min_length[6]|max_length[100]',
                'payment_receipt'   => 'uploaded[payment_receipt]|max_size[payment_receipt,4096]|ext_in[payment_receipt,jpg,jpeg,png,webp,pdf]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->to(base_url('cart'))
                    ->withInput()
                    ->with('reserve_modal_open', true)
                    ->with('reserve_errors', service('validation')->getErrors());
            }

            $paymentReference = trim((string) $this->request->getPost('payment_reference'));
            $paymentAmount = $requiredPaymentAmount;
            $pickupAtRaw = trim((string) $this->request->getPost('pickup_at'));
            $receiptFile = $this->request->getFile('payment_receipt');

            if ($paymentOption === 'full') {
                if ($pickupAtRaw === '') {
                    return redirect()->to(base_url('cart'))
                        ->withInput()
                        ->with('reserve_modal_open', true)
                        ->with('reserve_errors', ['pickup_at' => 'Please select your preferred pick-up date for full payment.']);
                }

                $pickupTimestamp = strtotime($pickupAtRaw);
                if ($pickupTimestamp === false) {
                    return redirect()->to(base_url('cart'))
                        ->withInput()
                        ->with('reserve_modal_open', true)
                        ->with('reserve_errors', ['pickup_at' => 'Invalid pick-up date format.']);
                }

                $todayStart = strtotime(date('Y-m-d'));
                if ($pickupTimestamp < $todayStart) {
                    return redirect()->to(base_url('cart'))
                        ->withInput()
                        ->with('reserve_modal_open', true)
                        ->with('reserve_errors', ['pickup_at' => 'Pick-up date cannot be in the past.']);
                }

                $pickupAt = date('Y-m-d 00:00:00', $pickupTimestamp);
            }

            if (!$receiptFile || !$receiptFile->isValid() || $receiptFile->hasMoved()) {
                return redirect()->to(base_url('cart'))
                    ->withInput()
                    ->with('reserve_modal_open', true)
                    ->with('reserve_errors', ['payment_receipt' => 'Please upload a valid GCash receipt.']);
            }

            $uploadDir = FCPATH . 'uploads/gcash_receipts';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }

            if (!is_dir($uploadDir)) {
                return redirect()->to(base_url('cart'))
                    ->withInput()
                    ->with('reserve_modal_open', true)
                    ->with('reserve_errors', ['payment_receipt' => 'Unable to prepare upload folder. Please try again.']);
            }

            $receiptName = $receiptFile->getRandomName();
            $receiptFile->move($uploadDir, $receiptName);
            $receiptRelativePath = 'uploads/gcash_receipts/' . $receiptName;
        }

        $reservationModel     = new \App\Models\ReservationModel();
        $reservationItemModel = new \App\Models\ReservationItemModel();
        $productItemModel     = new ProductItemModel();
        $db = \Config\Database::connect();

        $customerName = trim(session()->get('first_name') . ' ' . session()->get('last_name'));

        $db->transStart();

        try {
            // Insert reservation
            $reservationModel->insert([
                'reservation_ref' => $reservationModel->generateRef(),
                'customer_id'     => session()->get('user_id'),
                'customer_name'   => $customerName,
                'total_amount'    => $totalAmount,
                'total_items'     => $totalItems,
                'status'          => 'pending',
                'payment_option'  => $paymentOption,
                'payment_reference' => $paymentReference,
                'payment_receipt' => $receiptRelativePath,
                'pickup_at'       => $pickupAt,
            ]);

            $reservationId = $reservationModel->getInsertID();
            $reservedUntil = $paymentOption === 'partial'
                ? date('Y-m-d H:i:s', strtotime('+24 hours'))
                : null;

            // Reserve serial inventory per item and persist serial list.
            foreach ($cart as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $qty = (int) ($item['qty'] ?? 0);

                if ($productId <= 0 || $qty <= 0) {
                    throw new \RuntimeException('Invalid product data in reservation cart.');
                }

                $reservedSerials = $productItemModel->reserveFromStock(
                    $productId,
                    $qty,
                    (int) $reservationId,
                    $reservedUntil
                );

                $reservationItemModel->insert([
                    'reservation_id' => $reservationId,
                    'product_id'     => $productId,
                    'product_name'   => $item['name'],
                    'quantity'       => $qty,
                    'unit_price'     => (float) $item['price'],
                    'subtotal'       => $item['price'] * $qty,
                    'serial_numbers' => json_encode($reservedSerials, JSON_UNESCAPED_SLASHES),
                ]);

                $productItemModel->syncProductStock($productId);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to reserve serial inventory.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('cart'))
                ->withInput()
                ->with('reserve_modal_open', true)
                ->with('reserve_errors', ['payment_option' => $e->getMessage()]);
        }

        // Clear cart after reserving
        session()->remove('cart');

        // Fetch the saved reservation for display
        $reservation = $reservationModel->getWithItems($reservationId);

        return view('customer/reservation_confirm', [
            'reservation'      => $reservation,
            'paymentOption'    => $paymentLabel,
            'paymentReference' => $paymentReference,
            'paymentAmount'    => isset($paymentAmount) ? (float) $paymentAmount : null,
            'requiredDownpayment' => $paymentOption === 'partial' ? $requiredPaymentAmount : null,
            'vatAmount'        => $vatAmount,
            'subTotalAmount'   => $subTotalAmount,
            'paymentReceipt'   => $receiptRelativePath,
            'pickupAt'         => $pickupAt,
        ]);
    }
}
