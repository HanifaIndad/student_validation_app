<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<section class="py-16 px-4 max-w-2xl mx-auto">

    <!-- Success Icon -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-50 mb-4">
            <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold uppercase tracking-tight mb-1">Reservation Confirmed</h1>
        <p class="text-sm text-gray-500 mt-1">Ref: <span class="font-bold text-black"><?= esc($reservation['reservation_ref']) ?></span></p>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Reserved on <?= date('F d, Y — g:i A', strtotime($reservation['created_at'])) ?>
        </p>
        <?php if (!empty($reservation['customer_name'])): ?>
        <p class="text-sm text-gray-500 mt-1">For <span class="font-semibold"><?= esc($reservation['customer_name']) ?></span></p>
        <?php endif; ?>
        <?php if (!empty($paymentOption)): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Payment Option: <span class="font-bold text-black"><?= esc($paymentOption) ?></span>
        </p>
        <?php endif; ?>
        <?php if (!empty($paymentReference)): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            GCash Reference: <span class="font-bold text-black"><?= esc($paymentReference) ?></span>
        </p>
        <?php endif; ?>
        <?php if (!empty($pickupAt)): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Pick-up Date: <span class="font-bold text-black"><?= date('F d, Y', strtotime($pickupAt)) ?></span>
        </p>
        <?php endif; ?>
        <?php if (isset($paymentAmount) && $paymentAmount !== null): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Amount Paid: <span class="font-bold text-black">PHP <?= number_format((float) $paymentAmount, 2) ?></span>
        </p>
        <?php endif; ?>
        <?php if (!empty($requiredDownpayment)): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Required 40% Downpayment: <span class="font-bold text-black">PHP <?= number_format((float) $requiredDownpayment, 2) ?></span>
        </p>
        <?php endif; ?>
        <?php if (!empty($paymentReceipt)): ?>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Receipt:
            <a href="<?= base_url($paymentReceipt) ?>" target="_blank" class="font-bold text-emerald-600 hover:text-emerald-700 underline">
                View Uploaded Receipt
            </a>
        </p>
        <?php endif; ?>
    </div>

    <!-- Reserved Items -->
    <div class="border border-gray-200 mb-6">
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-100">
            <h2 class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Reserved Items</h2>
        </div>
        <div class="divide-y divide-gray-100">
            <?php foreach ($reservation['items'] as $item): ?>
            <div class="flex items-center gap-4 px-6 py-4">
                <div class="w-14 h-14 bg-gray-50 flex-shrink-0 overflow-hidden border border-gray-100">
                    <img src="<?= !empty($item['item_image']) ? base_url('uploads/products/' . esc($item['item_image'])) : 'https://placehold.co/56x56/e5e7eb/9ca3af?text=No+Image' ?>"
                        alt="<?= esc($item['product_name']) ?>"
                        class="w-full h-full object-cover" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[12px] font-bold uppercase truncate"><?= esc($item['product_name']) ?></p>
                    <p class="text-xs text-gray-500 mt-0.5">₱<?= number_format($item['unit_price'], 2) ?> × <?= (int)$item['quantity'] ?></p>
                </div>
                <p class="text-sm font-black flex-shrink-0">₱<?= number_format($item['subtotal'], 2) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Total -->
        <div class="flex justify-between items-center px-6 py-4 bg-gray-50 border-t border-gray-200">
            <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Total</span>
            <span class="text-lg font-black">₱<?= number_format($reservation['total_amount'], 2) ?></span>
        </div>
    </div>

    <!-- Notice -->
    <div class="bg-amber-50 border border-amber-200 px-5 py-4 mb-8">
        <p class="text-[11px] uppercase font-bold text-amber-700 tracking-widest mb-1">Pick-up Notice</p>
        <p class="text-xs text-amber-600 leading-relaxed">
            Please visit the shop to complete your purchase. Give your reference code
            <strong><?= esc($reservation['reservation_ref']) ?></strong> to the cashier.
            Reservations are held for a limited time.
        </p>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-3">
        <a href="<?= base_url('/') ?>"
           class="flex-1 text-center text-[10px] uppercase font-bold bg-black text-white py-3 hover:bg-gray-800 btn-transition">
            Continue Shopping
        </a>
        <a href="<?= base_url('customer/reservations') ?>"
           class="flex-1 text-center text-[10px] uppercase font-bold border border-gray-300 text-gray-700 py-3 hover:border-black hover:text-black btn-transition">
            Reservations
        </a>
    </div>

</section>

<?= $this->endSection() ?>
