<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<!-- BEGIN: Cart Page -->
<section class="py-12 px-4 max-w-4xl mx-auto">

    <!-- Page Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold uppercase tracking-tight">Your Cart</h1>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">
            Items reserved for pick-up
        </p>
    </div>

    <?php if (empty($cart)): ?>
        <div class="text-center py-24 border border-gray-100">
            <svg class="h-12 w-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="1.5"></path>
            </svg>
            <p class="text-gray-400 uppercase tracking-widest text-sm mb-4">Your cart is empty.</p>
            <a href="<?= base_url('customer/vape-kits') ?>"
                class="inline-block text-[10px] uppercase font-bold bg-black text-white px-6 py-2 hover:bg-gray-800 btn-transition">
                Browse Products
            </a>
        </div>
    <?php else: ?>

        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Cart Items -->
            <div class="flex-1" id="cartItemsList">
                <?php foreach ($cart as $cartKey => $item): ?>
                    <div class="flex gap-4 border-b border-gray-100 py-4 cart-row" id="row-<?= esc($cartKey) ?>">

                        <!-- Product Image -->
                        <div class="w-20 h-20 bg-gray-50 flex-shrink-0 overflow-hidden">
                            <img src="<?= !empty($item['image']) ? base_url('uploads/products/' . esc($item['image'])) : 'https://placehold.co/80x80/e5e7eb/9ca3af?text=No+Image' ?>"
                                alt="<?= esc($item['name']) ?>" class="w-full h-full object-cover" />
                        </div>

                        <!-- Details -->
                        <div class="flex-1 min-w-0">
                            <h3 class="text-[12px] font-bold uppercase truncate"><?= esc($item['name']) ?></h3>
                            <?php if (!empty($item['selected_color']) || !empty($item['selected_flavor']) || !empty($item['selected_nicotine'])): ?>
                                <p class="text-[10px] uppercase text-gray-500 mt-1">
                                    <?php if (!empty($item['selected_color'])): ?>
                                        Color: <?= esc($item['selected_color']) ?>
                                    <?php endif; ?>
                                    <?php if (!empty($item['selected_color']) && (!empty($item['selected_flavor']) || !empty($item['selected_nicotine']))): ?>
                                        ·
                                    <?php endif; ?>
                                    <?php if (!empty($item['selected_flavor'])): ?>
                                        Flavor: <?= esc($item['selected_flavor']) ?>
                                    <?php endif; ?>
                                    <?php if (!empty($item['selected_flavor']) && !empty($item['selected_nicotine'])): ?>
                                        ·
                                    <?php endif; ?>
                                    <?php if (!empty($item['selected_nicotine'])): ?>
                                        Nicotine: <?= esc($item['selected_nicotine']) ?>
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                            <p class="text-sm font-black mt-0.5">₱<?= number_format($item['price'], 2) ?></p>

                            <!-- Quantity controls -->
                            <div class="flex items-center gap-2 mt-2">
                                <button
                                    class="qty-btn w-6 h-6 border border-gray-300 text-sm font-bold hover:bg-black hover:text-white btn-transition"
                                    data-cart-key="<?= esc($cartKey) ?>" data-action="decrease">−</button>
                                <span class="qty-display text-sm font-bold w-6 text-center"><?= (int) $item['qty'] ?></span>
                                <button
                                    class="qty-btn w-6 h-6 border border-gray-300 text-sm font-bold hover:bg-black hover:text-white btn-transition"
                                    data-cart-key="<?= esc($cartKey) ?>" data-action="increase">+</button>
                            </div>
                        </div>

                        <!-- Row subtotal & remove -->
                        <div class="flex flex-col items-end justify-between flex-shrink-0">
                            <p class="row-subtotal text-sm font-black">
                                ₱<?= number_format($item['price'] * $item['qty'], 2) ?>
                            </p>
                            <button
                                class="remove-btn text-[9px] uppercase font-bold text-gray-400 hover:text-red-600 btn-transition"
                                data-cart-key="<?= esc($cartKey) ?>">
                                Remove
                            </button>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:w-64 flex-shrink-0">
                <div class="border border-gray-200 p-6">
                    <h2 class="text-[11px] uppercase font-bold tracking-widest mb-4">Summary</h2>

                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500 uppercase text-[10px] tracking-widest">Subtotal</span>
                        <span id="cartTotal" class="font-black">₱<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500 uppercase text-[10px] tracking-widest">VAT (12%)</span>
                        <span id="cartVat" class="text-sm font-semibold">₱<?= number_format($total * 0.12, 2) ?></span>
                    </div>
                    <div class="flex justify-between text-sm mb-4 border-t border-gray-200 pt-2 mt-2">
                        <span class="uppercase text-[10px] font-bold tracking-widest">Total</span>
                        <span id="cartGrandTotal" class="font-black">₱<?= number_format($total * 1.12, 2) ?></span>
                    </div>
                    <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-6">
                        Final price confirmed at pick-up.
                    </p>

                    <button id="clearCartBtn"
                        class="w-full text-[9px] uppercase font-bold border border-gray-300 text-gray-500 py-2 hover:border-red-500 hover:text-red-500 btn-transition mb-2">
                        Clear Cart
                    </button>

                          <a href="<?= session()->get('user_id') ? base_url('cart/reserve') : base_url('signup') ?>"
                              data-authenticated="<?= session()->get('user_id') ? '1' : '0' ?>"
                              data-subtotal-amount="<?= esc(number_format($total, 2, '.', '')) ?>"
                              data-vat-amount="<?= esc(number_format($total * 0.12, 2, '.', '')) ?>"
                              data-total-amount="<?= esc(number_format($total * 1.12, 2, '.', '')) ?>"
                              id="reserveNowCartBtn"
                       class="block text-center text-[9px] uppercase font-bold bg-emerald-500 text-white py-2.5 hover:bg-emerald-600 btn-transition mb-2">
                        Reserve Now
                    </a>

                    <a href="<?= base_url('/') ?>"
                        class="block text-center text-[9px] uppercase font-bold bg-black text-white py-2 hover:bg-gray-800 btn-transition">
                        Continue Shopping
                    </a>
                </div>
            </div>

        </div>

    <?php endif; ?>

</section>
<!-- END: Cart Page -->

<!-- GCash Payment Details Modal -->
<div id="gcashDetailsModal" class="fixed inset-0 z-50 hidden">
    <div id="gcashDetailsOverlay" class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg max-h-[85vh] bg-white border border-gray-200 shadow-xl relative overflow-hidden">
            <button type="button" id="closeGcashModalBtn" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-xl leading-none">&times;</button>

            <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                <h3 class="text-sm font-bold uppercase tracking-widest">GCash Payment Details</h3>
                <p class="text-xs text-gray-500 mt-1">Complete the details below before placing your reservation.</p>
            </div>

            <form id="gcashReserveForm" method="post" action="<?= base_url('cart/reserve') ?>" enctype="multipart/form-data" class="px-6 py-5 space-y-4 max-h-[68vh] overflow-y-auto">
                <?= csrf_field() ?>
                <input type="hidden" name="payment_option" id="paymentOptionInput" value="<?= esc(old('payment_option') ?: 'full') ?>">

                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2">
                    <p class="text-[10px] uppercase tracking-widest text-emerald-700">Selected Option</p>
                    <p id="selectedPaymentOptionText" class="text-sm font-bold text-emerald-800"><?= esc(old('payment_option') === 'partial' ? 'Partial Pay' : 'Full Payment') ?></p>
                </div>

                <div id="paymentSummaryBox" class="rounded-md border border-blue-200 bg-blue-50 px-3 py-3">
                    <p class="text-[10px] uppercase tracking-widest text-blue-700 mb-1">Payment Breakdown</p>
                    <p id="paymentSummarySubtotal" class="text-xs text-blue-900"></p>
                    <p id="paymentSummaryVat" class="text-xs text-blue-900"></p>
                    <p id="paymentSummaryTotal" class="text-xs text-blue-900"></p>
                    <p id="paymentSummaryRequired" class="text-xs text-blue-900"></p>
                    <p id="paymentSummaryBalance" class="text-xs text-blue-900"></p>
                </div>

                <div id="partialNonRefundableNotice" class="hidden rounded-md border border-amber-300 bg-amber-50 px-3 py-3">
                    <p class="text-[10px] uppercase tracking-widest text-amber-800 mb-1">Warning</p>
                    <p class="text-xs text-amber-900">"Please note that partial payments are non-refundable once you proceed. You have two days to finalize your reservation; otherwise, it will be automatically canceled."</p>
                </div>

                <div class="rounded-md border border-gray-200 bg-gray-50 px-3 py-3">
                    <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">Send payment to this GCash account</p>
                    <p class="text-sm font-semibold text-gray-800">0917-123-4567</p>
                    <p class="text-xs text-gray-600">Account Name: Bisdak Vape Shop</p>
                </div>

                <?php $reserveErrors = session()->getFlashdata('reserve_errors') ?? []; ?>
                <?php if (!empty($reserveErrors)): ?>
                    <div class="border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                        <?php foreach ($reserveErrors as $err): ?>
                            <p><?= esc($err) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="paymentReferenceInput" class="block text-[10px] uppercase tracking-widest text-gray-500 mb-1">Reference Number</label>
                    <input
                        id="paymentReferenceInput"
                        name="payment_reference"
                        type="text"
                        value="<?= esc(old('payment_reference')) ?>"
                        placeholder="e.g. 123456789012"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-emerald-500"
                        required>
                </div>

                <div id="pickupAtWrap" class="hidden">
                    <label for="pickupAtInput" class="block text-[10px] uppercase tracking-widest text-gray-500 mb-1">Preferred Pick-up Date</label>
                    <input
                        id="pickupAtInput"
                        name="pickup_at"
                        type="date"
                        value="<?= esc(old('pickup_at')) ?>"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-emerald-500">
                    <p class="text-[10px] text-gray-400 mt-1">Required for full payment reservations only.</p>
                </div>

                <div>
                    <label for="paymentReceiptInput" class="block text-[10px] uppercase tracking-widest text-gray-500 mb-1">GCash Receipt / Screenshot</label>
                    <input
                        id="paymentReceiptInput"
                        name="payment_receipt"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-emerald-500"
                        required>
                    <p class="text-[10px] text-gray-400 mt-1">Accepted: JPG, PNG, WEBP, PDF (max 4MB)</p>
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" id="cancelGcashModalBtn" class="flex-1 border border-gray-300 text-gray-600 text-[10px] uppercase font-bold py-2 hover:border-gray-500 hover:text-gray-800 btn-transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-emerald-500 text-white text-[10px] uppercase font-bold py-2 hover:bg-emerald-600 btn-transition">Continue</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const cartBase = '<?= base_url() ?>';

    function postCart(url, body) {
        const csrf = getCsrf();
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf.value
            },
            body: body + `&${csrf.name}=${encodeURIComponent(csrf.value)}`
        }).then(r => r.json());
    }

    // Quantity buttons
    document.querySelectorAll('.qty-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const cartKey = this.dataset.cartKey;
            const action = this.dataset.action;
            const row = document.getElementById('row-' + cartKey);
            const display = row.querySelector('.qty-display');
            let currentQty = parseInt(display.textContent, 10);

            const newQty = action === 'increase' ? currentQty + 1 : Math.max(0, currentQty - 1);

            postCart(cartBase + 'cart/update', `cart_key=${encodeURIComponent(cartKey)}&qty=${newQty}`)
                .then(data => {
                    if (data.success) {
                        if (newQty === 0) {
                            row.remove();
                        } else {
                            display.textContent = newQty;
                            // Update subtotal for the row
                            const priceEl = row.querySelector('.row-subtotal');
                            // Re-fetch price from the current display isn't straightforward;
                            // reload page for accuracy when qty drops to 0 edge already handled
                        }
                        document.getElementById('cartTotal').textContent = '₱' + data.total;
                        const vat = (parseFloat(data.total.replace(/,/g,'')) * 0.12).toFixed(2);
                        const grand = (parseFloat(data.total.replace(/,/g,'')) * 1.12).toFixed(2);
                        document.getElementById('cartVat').textContent = '₱' + parseFloat(vat).toLocaleString('en-US',{minimumFractionDigits:2});
                        document.getElementById('cartGrandTotal').textContent = '₱' + parseFloat(grand).toLocaleString('en-US',{minimumFractionDigits:2});
                        if (typeof updateCartBadge === 'function') updateCartBadge(data.cart_count);

                        // If cart is now empty, reload to show empty state
                        if (data.cart_count === 0) location.reload();
                    }
                });
        });
    });

    // Remove buttons
    document.querySelectorAll('.remove-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const cartKey = this.dataset.cartKey;

            postCart(cartBase + 'cart/remove', `cart_key=${encodeURIComponent(cartKey)}`)
                .then(data => {
                    if (data.success) {
                        document.getElementById('row-' + cartKey)?.remove();
                        document.getElementById('cartTotal').textContent = '₱' + data.total;
                        const vat2 = (parseFloat(data.total.replace(/,/g,'')) * 0.12).toFixed(2);
                        const grand2 = (parseFloat(data.total.replace(/,/g,'')) * 1.12).toFixed(2);
                        document.getElementById('cartVat').textContent = '₱' + parseFloat(vat2).toLocaleString('en-US',{minimumFractionDigits:2});
                        document.getElementById('cartGrandTotal').textContent = '₱' + parseFloat(grand2).toLocaleString('en-US',{minimumFractionDigits:2});
                        if (typeof updateCartBadge === 'function') updateCartBadge(data.cart_count);

                        if (data.cart_count === 0) location.reload();
                    }
                });
        });
    });

    // Clear cart
    document.getElementById('clearCartBtn')?.addEventListener('click', async function () {
        const result = await Swal.fire({
            icon: 'warning',
            title: 'Clear Cart?',
            text: 'Remove all items from your cart?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Clear',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#111827',
            cancelButtonColor: '#dc2626'
        });

        if (!result.isConfirmed) return;

        postCart(cartBase + 'cart/clear', '')
            .then(data => {
                if (data.success) {
                    if (typeof updateCartBadge === 'function') updateCartBadge(0);
                    location.reload();
                }
            });
    });

    // Reserve now (cart page): ask customer to choose payment option.
    const gcashDetailsModal = document.getElementById('gcashDetailsModal');
    const paymentOptionInput = document.getElementById('paymentOptionInput');
    const selectedPaymentOptionText = document.getElementById('selectedPaymentOptionText');
    const paymentSummarySubtotal = document.getElementById('paymentSummarySubtotal');
    const paymentSummaryVat = document.getElementById('paymentSummaryVat');
    const paymentSummaryTotal = document.getElementById('paymentSummaryTotal');
    const paymentSummaryRequired = document.getElementById('paymentSummaryRequired');
    const paymentSummaryBalance = document.getElementById('paymentSummaryBalance');
    const gcashReserveForm = document.getElementById('gcashReserveForm');
    const partialNonRefundableNotice = document.getElementById('partialNonRefundableNotice');
    const pickupAtWrap = document.getElementById('pickupAtWrap');
    const pickupAtInput = document.getElementById('pickupAtInput');

    function formatPhp(amount) {
        return 'PHP ' + Number(amount).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function getReserveTotalAmount() {
        const reserveBtn = document.getElementById('reserveNowCartBtn');
        const rawTotal = reserveBtn?.dataset?.totalAmount ?? '0';
        const parsed = parseFloat(rawTotal);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function getReserveSubtotalAmount() {
        const reserveBtn = document.getElementById('reserveNowCartBtn');
        const rawSubtotal = reserveBtn?.dataset?.subtotalAmount ?? '0';
        const parsed = parseFloat(rawSubtotal);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function getReserveVatAmount() {
        const reserveBtn = document.getElementById('reserveNowCartBtn');
        const rawVat = reserveBtn?.dataset?.vatAmount ?? '0';
        const parsed = parseFloat(rawVat);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function updatePaymentAmountRequirement(option) {
        const reserveSubtotal = getReserveSubtotalAmount();
        const reserveVat = getReserveVatAmount();
        const reserveTotal = getReserveTotalAmount();
        const requiredAmount = option === 'partial'
            ? Number((reserveTotal * 0.4).toFixed(2))
            : Number(reserveTotal.toFixed(2));
        const remainingBalance = Number((reserveTotal - requiredAmount).toFixed(2));

        if (paymentSummarySubtotal && paymentSummaryVat && paymentSummaryTotal && paymentSummaryRequired && paymentSummaryBalance) {
            paymentSummarySubtotal.textContent = `Subtotal: ${formatPhp(reserveSubtotal)}`;
            paymentSummaryVat.textContent = `VAT (12%): ${formatPhp(reserveVat)}`;
            paymentSummaryTotal.textContent = `Total Amount: ${formatPhp(reserveTotal)}`;
            paymentSummaryRequired.textContent = option === 'partial'
                ? `Minimum Partial Pay (40%): ${formatPhp(requiredAmount)}`
                : `Required Payment (100%): ${formatPhp(requiredAmount)}`;
            paymentSummaryBalance.textContent = option === 'partial'
                ? `Remaining Balance: ${formatPhp(remainingBalance)}`
                : 'Remaining Balance: PHP 0.00';
        }

        if (partialNonRefundableNotice) {
            partialNonRefundableNotice.classList.toggle('hidden', option !== 'partial');
        }

        const isFullPayment = option === 'full';
        if (pickupAtWrap && pickupAtInput) {
            pickupAtWrap.classList.toggle('hidden', !isFullPayment);
            pickupAtInput.required = isFullPayment;

            if (isFullPayment) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                pickupAtInput.min = now.toISOString().slice(0, 10);
            }
        }
    }

    function openGcashDetailsModal(option) {
        if (!gcashDetailsModal || !paymentOptionInput || !selectedPaymentOptionText) return;

        paymentOptionInput.value = option;
        selectedPaymentOptionText.textContent = option === 'partial' ? 'Partial Pay' : 'Full Payment';
        updatePaymentAmountRequirement(option);
        gcashDetailsModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeGcashDetailsModal() {
        if (!gcashDetailsModal) return;

        gcashDetailsModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.getElementById('closeGcashModalBtn')?.addEventListener('click', closeGcashDetailsModal);
    document.getElementById('cancelGcashModalBtn')?.addEventListener('click', closeGcashDetailsModal);
    document.getElementById('gcashDetailsOverlay')?.addEventListener('click', closeGcashDetailsModal);

    gcashReserveForm?.addEventListener('submit', async function (e) {
        if (!paymentOptionInput || paymentOptionInput.value !== 'partial') return;

        e.preventDefault();

        const confirmPartial = await Swal.fire({
            title: 'Confirm Partial Payment',
            text: 'This partial GCash payment is non-refundable once you continue. Pending reservations are automatically cancelled after 2 days.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Continue Payment',
            cancelButtonText: 'Review Details',
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#6b7280'
        });

        if (!confirmPartial.isConfirmed) return;
        gcashReserveForm.submit();
    });

    document.getElementById('reserveNowCartBtn')?.addEventListener('click', async function (e) {
        e.preventDefault();

        const targetUrl = this.getAttribute('href');
        const isAuthenticated = this.dataset.authenticated === '1';
        const reserveTotal = getReserveTotalAmount();
        const partialMin = Number((reserveTotal * 0.4).toFixed(2));

        // Guests are redirected to signup/login flow as before.
        if (!isAuthenticated || !targetUrl.includes('cart/reserve')) {
            window.location.href = targetUrl;
            return;
        }

        const result = await Swal.fire({
            title: 'Choose Payment Option',
            text: 'Select how you want to pay for this reservation.',
            input: 'radio',
            inputOptions: {
                full: `Full Payment`,
                partial: `Partial Pay`
            },
            inputValue: 'full',
            showCancelButton: true,
            confirmButtonText: 'Continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            inputValidator: (value) => {
                if (!value) return 'Please choose a payment option.';
                return null;
            }
        });

        if (!result.isConfirmed) return;
        openGcashDetailsModal(result.value);
    });

    <?php if (session()->getFlashdata('reserve_modal_open')): ?>
        openGcashDetailsModal('<?= esc(old('payment_option') ?: 'full') ?>');
    <?php endif; ?>
</script>
<?= $this->endSection() ?>