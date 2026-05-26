<?= $this->extend('layouts/app_main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/cashier-pos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ── POS Header ── -->
<div class="flex items-center justify-between mb-3 sm:mb-4 gap-2">
    <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-white text-lg">point_of_sale</span>
        </div>
        <h1 class="text-base sm:text-xl font-extrabold text-[#1a1a1a]">Point of Sale</h1>
    </div>

    <div class="flex items-center gap-2">
        <a href="<?= base_url('cashier/transactions-history') ?>"
            class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 bg-white hover:bg-gray-50 border border-gray-200 rounded-lg transition-all shadow-sm">
            <span class="material-symbols-outlined text-gray-400 text-sm">receipt_long</span>
            <span class="text-gray-600 text-xs font-medium hidden sm:inline">Transactions</span>
        </a>
        <div
            class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 bg-white border border-gray-200 rounded-lg shadow-sm">
            <span class="material-symbols-outlined text-gray-400 text-sm">person</span>
            <span
                class="text-gray-600 text-xs font-medium hidden sm:inline max-w-[100px] truncate"><?= esc(session()->get('full_name')) ?></span>
        </div>
    </div>
</div>

<!-- ── POS Container ── -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

    <!-- ── Barcode Scanner Bar ── -->
    <div class="bg-gray-50 border-b border-gray-200 p-2 sm:p-3">
        <div class="flex items-center gap-2">
            <div class="relative flex-1 min-w-0">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">barcode_scanner</span>
                <input type="text" id="barcodeInput" placeholder="Scan barcode…"
                    class="w-full bg-white border border-gray-200 text-[#1a1a1a] pl-9 pr-3 sm:pr-28 py-2 rounded-lg focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 transition-all text-sm placeholder:text-gray-400 shadow-sm"
                    autocomplete="off" autofocus>
                <div class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 items-center gap-2">
                    <div class="flex items-center gap-1 text-xs">
                        <span class="text-gray-400">Items:</span>
                        <span id="quickItemCount" class="text-[#1a1a1a] font-semibold">0</span>
                    </div>
                    <div class="w-px h-3 bg-gray-200"></div>
                    <div class="flex items-center gap-1 text-xs">
                        <span class="text-gray-400">Total:</span>
                        <span id="quickSubtotal" class="text-emerald-600 font-semibold">₱0</span>
                    </div>
                </div>
            </div>

            <button onclick="openManualEntry()" title="Manual entry (F3)"
                class="flex-shrink-0 flex items-center gap-1 px-2.5 sm:px-3 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 hover:text-[#1a1a1a] rounded-lg transition-all text-xs font-medium whitespace-nowrap shadow-sm">
                <span class="material-symbols-outlined text-sm">edit</span>
                <span class="hidden sm:inline">Reservations</span>
            </button>
        </div>

        <div class="flex items-center gap-4 mt-1.5 sm:hidden text-xs text-gray-500">
            <span>Items: <strong id="quickItemCountMobile" class="text-[#1a1a1a]">0</strong></span>
            <span>Total: <strong id="quickSubtotalMobile" class="text-emerald-600">₱0</strong></span>
        </div>

        <div id="scanFeedback" class="hidden mt-1.5 sm:mt-2"></div>
    </div>

    <!-- ════════════════════════════════════════════════════════
         MOBILE TABS (visible below lg)
    ════════════════════════════════════════════════════════ -->
    <div class="lg:hidden flex border-b border-gray-200">
        <button id="tabCart" onclick="switchTab('cart')"
            class="pos-tab active flex-1 flex items-center justify-center gap-2 py-3 text-xs font-semibold uppercase tracking-wider transition-colors">
            <span class="material-symbols-outlined text-base">shopping_cart</span>
            Cart
            <span id="cartBadgeMobile"
                class="hidden px-1.5 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full leading-none">0</span>
        </button>
        <button id="tabCheckout" onclick="switchTab('checkout')"
            class="pos-tab flex-1 flex items-center justify-center gap-2 py-3 text-xs font-semibold uppercase tracking-wider transition-colors">
            <span class="material-symbols-outlined text-base">payments</span>
            Checkout
        </button>
    </div>

    <!-- ════════════════════════════════════════════════════════
         MAIN CONTENT — two-column on lg+, tabbed on mobile
    ════════════════════════════════════════════════════════ -->
    <div class="lg:grid lg:grid-cols-3">

        <!-- ── CART PANEL ── -->
        <div id="paneCart" class="pos-pane visible lg:flex lg:flex-col lg:col-span-2 lg:border-r lg:border-gray-200">

            <!-- Cart header -->
            <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <h3 class="text-[#1a1a1a] font-semibold text-sm">Cart</h3>
                    <span id="cartBadge"
                        class="hidden px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">0</span>
                </div>
                <button onclick="clearCart()"
                    class="text-gray-400 hover:text-red-500 text-xs font-medium transition-colors flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">delete</span>
                    Clear
                </button>
            </div>

            <!-- Cart items (scrollable) -->
            <div id="cartItems" class="flex-1 overflow-y-auto p-4 sm:p-6 pos-panel">
                <div class="h-full flex items-center justify-center">
                    <div class="text-center">
                        <div
                            class="w-14 sm:w-16 h-14 sm:h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="material-symbols-outlined text-gray-300 text-2xl">shopping_cart</span>
                        </div>
                        <p class="text-gray-500 text-sm">Cart is empty</p>
                        <p class="text-gray-400 text-xs mt-1">Scan items to begin</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── CHECKOUT PANEL ── -->
        <div id="paneCheckout" class="pos-pane lg:flex lg:flex-col lg:col-span-1 bg-gray-50">
            <div class="flex flex-col pos-panel">

                <!-- Scrollable content -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6">

                    <!-- Summary -->
                    <div class="space-y-2.5 sm:space-y-3 mb-4 sm:mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Subtotal</span>
                            <span id="subtotal" class="text-[#1a1a1a] font-medium">₱0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Tax (12%)</span>
                            <span id="taxAmount" class="text-[#1a1a1a] font-medium">₱0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Items</span>
                            <span id="itemCount" class="text-[#1a1a1a] font-medium">0</span>
                        </div>
                        <div class="h-px bg-gray-200"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-[#1a1a1a] font-semibold">Total</span>
                            <span id="grandTotal" class="text-emerald-600 font-extrabold text-lg sm:text-xl">₱0.00</span>
                        </div>
                        <div id="partialSummaryWrap" class="hidden pt-2 mt-1 border-t border-amber-100 space-y-1.5">
                            <div class="flex justify-between text-sm">
                                <span class="text-amber-700">Partial (40%)</span>
                                <span id="partialPaidAmount" class="text-amber-800 font-semibold">₱0.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-amber-700">Remaining Balance</span>
                                <span id="partialRemainingAmount" class="text-amber-900 font-bold">₱0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method (hidden, defaults to cash) -->
                    <input type="hidden" id="paymentMethod" value="cash">

                    <!-- Payment Amount -->
                    <div class="mb-3 sm:mb-4">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <label class="text-gray-500 text-xs font-medium block">Payment Amount</label>
                            <span id="paymentStatusBadge" class="hidden text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">Paid</span>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">₱</span>
                            <input type="number" id="paymentAmount" step="0.01" min="0"
                                class="w-full bg-white border border-gray-200 text-[#1a1a1a] pl-7 pr-3 py-3 rounded-lg focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 transition-all text-right font-semibold text-base sm:text-lg shadow-sm disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed"
                                placeholder="0.00" autocomplete="off">
                        </div>
                        <div id="paymentLockedNote" class="hidden mt-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] text-emerald-700"></div>
                        <div id="partialPaymentNote" class="hidden mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] text-amber-800"></div>
                        <div id="quickAmounts" class="hidden"></div>
                    </div>

                    <!-- Change Display -->
                    <div id="changeSection" class="hidden mb-4 sm:mb-6">
                        <div id="changeDisplay" class="bg-emerald-50 border border-emerald-200 rounded-lg p-3">
                            <div class="flex items-center justify-between">
                                <span id="changeLabel" class="text-emerald-600 text-sm font-medium">Change</span>
                                <span id="changeAmount" class="text-emerald-600 font-bold text-lg">₱0.00</span>
                            </div>
                        </div>
                    </div><!-- end changeSection -->

                </div><!-- end scrollable content -->

                <!-- Action Buttons -->
                <div class="p-3 sm:p-4 pt-2 border-t border-gray-100 space-y-1.5">
                    <button id="checkoutBtn" onclick="completeTransaction()"
                        class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-2 sm:py-2.5 rounded-lg font-semibold text-xs transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-emerald-500 flex items-center justify-center gap-1.5 shadow-sm"
                        disabled>
                        <span class="material-symbols-outlined text-base">check_circle</span>
                        Complete Payment
                    </button>
                    <button onclick="clearCart()"
                        class="w-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-500 hover:text-gray-700 py-1.5 rounded-lg font-medium text-xs transition-all shadow-sm">
                        Cancel
                    </button>

                    <p class="hidden lg:block text-center text-gray-1000 font-mono text-xs pt-0.5">
                        F2 Payment · F3 Reservations · F9 Checkout · Esc Clear
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->include('cashier/modals/void_cart_item') ?>

<?= $this->include('cashier/modals/manual_entry') ?>

<?= $this->include('cashier/modals/payment_receipt') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // ============================================================
    // MOBILE TAB SWITCHER
    // ============================================================
    function switchTab(tab) {
        const paneCart = document.getElementById('paneCart');
        const paneCheckout = document.getElementById('paneCheckout');
        const tabCart = document.getElementById('tabCart');
        const tabCheckout = document.getElementById('tabCheckout');

        if (tab === 'cart') {
            paneCart.classList.add('visible');
            paneCheckout.classList.remove('visible');
            tabCart.classList.add('active');
            tabCheckout.classList.remove('active');
        } else {
            paneCart.classList.remove('visible');
            paneCheckout.classList.add('visible');
            tabCart.classList.remove('active');
            tabCheckout.classList.add('active');
        }
    }

    // On desktop (lg+) both panels must always be flex regardless of tab state
    function ensureDesktopPanels() {
        if (window.innerWidth >= 1024) {
            document.getElementById('paneCart').classList.add('visible');
            document.getElementById('paneCheckout').classList.add('visible');
        }
    }
    window.addEventListener('resize', ensureDesktopPanels);
    ensureDesktopPanels();

    // ============================================================
    // STATE
    // ============================================================
    const TAX_RATE = 0.12;
    let cartTotal = 0;
    let isProcessing = false;
    let manualSearchTimeout = null;
    let manualReservationData = null;
    let currentCustomerName = 'Walk-in Customer';
    let currentCustomerType = 'walk_in';
    let currentReservationRef = null;
    let currentReservationPaidAt = null;
    let currentReservationIsFullyPaid = false;
    let currentReservationPaymentOption = null;

    let allProducts = <?= json_encode($products ?? []) ?>;

    const CART_KEY = 'pos_cart_<?= session()->get('user_id') ?>';

    function saveCart() {
        try {
            sessionStorage.setItem(CART_KEY, JSON.stringify(cart));
        } catch (e) {}
    }

    function loadCart() {
        try {
            const r = sessionStorage.getItem(CART_KEY);
            return r ? JSON.parse(r) : [];
        } catch (e) {
            return [];
        }
    }

    function clearSavedCart() {
        try {
            sessionStorage.removeItem(CART_KEY);
        } catch (e) {}
    }

    let cart = loadCart();
    hydrateCartSerialPreviews();

    const _csrf = {
        name: '<?= csrf_token() ?>',
        token: '<?= csrf_hash() ?>',
        headers() {
            return {
                [this.name]: this.token
            };
        },
        refresh(resp) {
            const t = resp.headers.get('X-CSRF-TOKEN');
            if (t) this.token = t;
        }
    };

    // ============================================================
    // PRODUCT CACHE
    // ============================================================
    async function refreshProductCache() {
        try {
            const resp = await fetch('<?= base_url('cashier/pos/products') ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!resp.ok) return;
            const result = await resp.json();
            if (result.status === 'success' && Array.isArray(result.products)) {
                allProducts = result.products;
                hydrateCartSerialPreviews();
                if (cart.length > 0) {
                    updateCart();
                }
            }
        } catch (err) {
            console.warn('[POS] Product cache refresh failed:', err);
        }
    }

    function syncLocalStock(productId, delta) {
        const p = allProducts.find(p => parseInt(p.product_id) === productId);
        if (!p) return;
        p.stock = Math.max(0, parseInt(p.stock) - delta);
        if (p.stock <= 0) p.status = 'out_of_stock';
        else if (p.stock <= (parseInt(p.low_stock_alert) || 10)) p.status = 'low_stock';
        else p.status = 'in_stock';
    }

    function normalizeSerialNumbers(raw) {
        if (Array.isArray(raw)) {
            const flattened = [];

            raw.forEach(entry => {
                if (Array.isArray(entry)) {
                    entry.forEach(nested => flattened.push(String(nested ?? '').trim()));
                    return;
                }

                flattened.push(String(entry ?? '').trim());
            });

            return [...new Set(flattened.filter(value => value !== '' && value.toLowerCase() !== 'null'))];
        }

        if (typeof raw === 'string') {
            const text = raw.trim();
            if (!text || text.toLowerCase() === 'null') {
                return [];
            }

            try {
                const parsed = JSON.parse(text);
                if (Array.isArray(parsed) || typeof parsed === 'string') {
                    return normalizeSerialNumbers(parsed);
                }
            } catch (e) {
                // Keep plain text parsing below.
            }

            const parts = text.split(/\s*[,;\n|]+\s*/g).map(value => value.trim());
            return [...new Set(parts.filter(value => value !== '' && value.toLowerCase() !== 'null'))];
        }

        return [];
    }

    function getSerialPoolForItem(item) {
        const selected = normalizeSerialNumbers(item.selected_serials);
        if (selected.length > 0) {
            return selected;
        }

        return normalizeSerialNumbers(item.available_serials);
    }

    function getSerialPreviewMeta(item) {
        const quantity = Math.max(0, parseInt(item.quantity) || 0);
        const serialPool = getSerialPoolForItem(item);

        if (serialPool.length === 0) {
            return {
                text: 'Serial number(s): —',
                title: 'No serial assigned yet',
                hasSerial: false,
            };
        }

        const serialsForLine = quantity > 0 ? serialPool.slice(0, quantity) : serialPool.slice(0, 1);
        const visibleSerials = serialsForLine.slice(0, 3);

        let suffix = '';
        if (serialsForLine.length > visibleSerials.length) {
            suffix += `, +${serialsForLine.length - visibleSerials.length} more`;
        }

        if (quantity > serialsForLine.length) {
            suffix += ` (${quantity - serialsForLine.length} pending assignment)`;
        }

        return {
            text: `Serial number(s): ${visibleSerials.join(', ')}${suffix}`,
            title: serialsForLine.join(', '),
            hasSerial: true,
        };
    }

    function renderCartSerialLine(item) {
        const serialMeta = getSerialPreviewMeta(item);
        const colorClass = serialMeta.hasSerial ? 'text-indigo-600' : 'text-gray-400';

        return `<p class="${colorClass} text-[11px] mt-0.5 break-words" title="${escapeHtml(serialMeta.title)}">${escapeHtml(serialMeta.text)}</p>`;
    }

    function hydrateCartSerialPreviews() {
        if (!Array.isArray(cart)) {
            cart = [];
            return;
        }

        cart = cart.map(item => {
            const productId = parseInt(item.product_id);
            const cached = allProducts.find(product => parseInt(product.product_id) === productId);
            const selectedSerials = normalizeSerialNumbers(item.selected_serials);
            const availableSerials = selectedSerials.length > 0
                ? selectedSerials
                : normalizeSerialNumbers((cached && cached.available_serials) ? cached.available_serials : item.available_serials);

            return {
                ...item,
                selected_serials: selectedSerials,
                available_serials: availableSerials,
            };
        });
    }

    // ============================================================
    // CART FUNCTIONS
    // ============================================================
    function addToCart(product, qty = 1, options = {}) {
        const pid = parseInt(product.product_id);
        const existingItem = cart.find(i => i.product_id === pid);
        const cached = allProducts.find(p => parseInt(p.product_id) === pid);
        const selectedSerials = normalizeSerialNumbers(options.selected_serials ?? options.selectedSerials);
        const stockSerials = normalizeSerialNumbers((cached && cached.available_serials) ? cached.available_serials : product.available_serials);
        const serialPool = selectedSerials.length > 0 ? selectedSerials : stockSerials;

        if (existingItem) {
            const availStock = cached ? parseInt(cached.stock) : parseInt(product.stock);
            const canAdd = Math.min(qty, availStock - existingItem.quantity);
            if (canAdd > 0) {
                existingItem.quantity += canAdd;
                syncLocalStock(pid, canAdd);
                if (selectedSerials.length > 0) {
                    existingItem.selected_serials = selectedSerials;
                } else if ((!Array.isArray(existingItem.available_serials) || existingItem.available_serials.length === 0) && serialPool.length > 0) {
                    existingItem.available_serials = serialPool;
                }
                if (canAdd < qty) showFeedback('warning', `Only ${canAdd} more added — stock limit reached for ${product.item_name}`);
            } else {
                showFeedback('warning', `Stock limit reached for ${product.item_name}`);
                return;
            }
        } else {
            const liveStock = cached ? parseInt(cached.stock) : parseInt(product.stock ?? 0);
            if (!liveStock || liveStock <= 0) {
                showFeedback('error', `${product.item_name} is out of stock`);
                return;
            }
            const addQty = Math.min(qty, liveStock);
            cart.push({
                ...product,
                product_id: pid,
                stock: liveStock,
                quantity: addQty,
                selected_serials: selectedSerials,
                available_serials: serialPool,
            });
            syncLocalStock(pid, addQty);
            if (addQty < qty) {
                showFeedback('warning', `Only ${addQty} added — stock limit for ${product.item_name}`);
                return;
            }
        }

        updateCart();
        showFeedback('success', `Added: ${product.item_name}`);
    }

    function updateQuantity(productId, change) {
        const pid = parseInt(productId);
        const item = cart.find(i => i.product_id === pid);
        if (!item) return;
        const newQty = item.quantity + change;
        if (newQty <= 0) {
            openVoidItemModal(pid);
            return;
        }
        const cached = allProducts.find(p => parseInt(p.product_id) === pid);
        const availInCache = cached ? parseInt(cached.stock) : 0;
        if (change > 0 && availInCache <= 0) {
            showFeedback('warning', `No more stock for ${item.item_name}`);
            return;
        }
        item.quantity = newQty;
        syncLocalStock(pid, change);
        updateCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        Swal.fire({
            title: 'Clear cart?',
            text: 'All items will be removed',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Clear',
            cancelButtonText: 'Cancel',
            background: '#fff',
            color: '#1a1a1a'
        }).then(result => {
            if (result.isConfirmed) {
                cart = [];
                currentCustomerName = 'Walk-in Customer';
                currentCustomerType = 'walk_in';
                currentReservationRef = null;
                currentReservationPaidAt = null;
                currentReservationIsFullyPaid = false;
                currentReservationPaymentOption = null;
                clearSavedCart();
                document.getElementById('paymentAmount').value = '';
                document.getElementById('paymentMethod').value = 'cash';
                syncPaymentFieldState();
                updateCart();
                document.getElementById('barcodeInput').focus();
            }
        });
    }

    // ============================================================
    // CART RENDER
    // ============================================================
    function updateCart() {
        const cartContainer = document.getElementById('cartItems');

        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="h-full flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-14 sm:w-16 h-14 sm:h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="material-symbols-outlined text-gray-300 text-2xl">shopping_cart</span>
                        </div>
                        <p class="text-gray-400 text-sm">Cart is empty</p>
                        <p class="text-gray-400 text-xs mt-1">Scan items to begin</p>
                    </div>
                </div>`;
            ['cartBadge', 'cartBadgeMobile'].forEach(id => document.getElementById(id)?.classList.add('hidden'));
            document.getElementById('quickAmounts')?.classList.add('hidden');
        } else {
            cartContainer.innerHTML = `
                <div class="space-y-2 sm:space-y-3">
                    ${cart.map(item => `
                        <div class="bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl p-3 sm:p-4 transition-all group">
                            <div class="flex gap-2 sm:gap-3">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    ${item.item_image
                    ? `<img src="<?= base_url('uploads/products/') ?>${escapeHtml(item.item_image)}" class="w-full h-full object-cover" alt="${escapeHtml(item.item_name)}">`
                    : '<div class="w-full h-full flex items-center justify-center"><span class="material-symbols-outlined text-gray-300">inventory_2</span></div>'
                }
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-1 mb-1.5 sm:mb-2">
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-[#1a1a1a] text-xs sm:text-sm font-medium line-clamp-1">${escapeHtml(item.item_name)}</h4>
                                            ${renderCartSerialLine(item)}
                                            ${item.stock <= (parseInt(item.low_stock_alert) || 10)
                    ? `<p class="text-yellow-400 text-xs mt-0.5">Low stock: ${item.stock} left</p>`
                    : ''
                }
                                        </div>
                                        <button data-product-id="${item.product_id}" data-action="void"
                                            class="cart-action-btn flex-shrink-0 flex items-center gap-1 px-2 py-1 bg-red-50 hover:bg-red-100 border border-red-200 hover:border-red-300 text-red-500 hover:text-red-600 rounded-lg text-xs font-medium transition-all whitespace-nowrap">
                                            <span class="material-symbols-outlined text-sm">remove_shopping_cart</span>
                                            <span class="hidden sm:inline">Void</span>
                                        </button>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 sm:gap-2">
                                            <button data-product-id="${item.product_id}" data-action="decrease"
                                                class="cart-action-btn w-6 h-6 sm:w-7 sm:h-7 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-lg flex items-center justify-center transition-all">
                                                <span class="material-symbols-outlined text-xs sm:text-sm text-gray-600">remove</span>
                                            </button>
                                            <span class="text-[#1a1a1a] font-semibold text-sm min-w-[1.5rem] text-center">${item.quantity}</span>
                                            <button data-product-id="${item.product_id}" data-action="increase"
                                                class="cart-action-btn w-6 h-6 sm:w-7 sm:h-7 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-lg flex items-center justify-center transition-all"
                                                ${item.quantity >= item.stock ? 'disabled' : ''}>
                                                <span class="material-symbols-outlined text-xs sm:text-sm text-gray-600">add</span>
                                            </button>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-gray-400 text-xs">₱${parseFloat(item.price).toFixed(2)}</p>
                                            <p class="text-emerald-600 font-semibold text-sm">₱${(parseFloat(item.price) * item.quantity).toFixed(2)}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>`;

            attachCartEventListeners();

            const count = cart.length;
            ['cartBadge', 'cartBadgeMobile'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.textContent = count;
                    el.classList.remove('hidden');
                }
            });
        }

        cartTotal = cart.reduce((sum, i) => sum + (parseFloat(i.price) * i.quantity), 0);
        const taxAmount = getTaxAmount();
        const grandTotal = getGrandTotalAmount();
        const displayTotal = getRequiredPaymentAmount();
        const totalItems = cart.reduce((sum, i) => sum + i.quantity, 0);

        const subtotalEl = document.getElementById('subtotal');
        if (subtotalEl) subtotalEl.textContent = `₱${cartTotal.toFixed(2)}`;

        const taxEl = document.getElementById('taxAmount');
        if (taxEl) taxEl.textContent = `₱${taxAmount.toFixed(2)}`;

        const grandTotalEl = document.getElementById('grandTotal');
        if (grandTotalEl) grandTotalEl.textContent = `₱${displayTotal.toFixed(2)}`;

        const partialSummaryWrap = document.getElementById('partialSummaryWrap');
        const partialPaidAmount = document.getElementById('partialPaidAmount');
        const partialRemainingAmount = document.getElementById('partialRemainingAmount');
        const isPartialReservation = currentCustomerType === 'reservation' && currentReservationPaymentOption === 'partial';
        if (partialSummaryWrap && partialPaidAmount && partialRemainingAmount) {
            if (isPartialReservation && grandTotal > 0) {
                const paid40 = Number((grandTotal * 0.4).toFixed(2));
                const remaining = Number((grandTotal - paid40).toFixed(2));
                partialPaidAmount.textContent = `₱${paid40.toFixed(2)}`;
                partialRemainingAmount.textContent = `₱${remaining.toFixed(2)}`;
                partialSummaryWrap.classList.remove('hidden');
            } else {
                partialSummaryWrap.classList.add('hidden');
                partialPaidAmount.textContent = '₱0.00';
                partialRemainingAmount.textContent = '₱0.00';
            }
        }

        document.getElementById('itemCount').textContent = totalItems;
        document.getElementById('quickItemCount').textContent = totalItems;
        document.getElementById('quickSubtotal').textContent = `₱${displayTotal.toFixed(2)}`;
        // Mobile quick totals
        const qim = document.getElementById('quickItemCountMobile');
        const qsm = document.getElementById('quickSubtotalMobile');
        if (qim) qim.textContent = totalItems;
        if (qsm) qsm.textContent = `₱${displayTotal.toFixed(2)}`;

        document.getElementById('checkoutBtn').disabled = cart.length === 0;
        calculateChange();
        saveCart();
    }

    function attachCartEventListeners() {
        document.querySelectorAll('.cart-action-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = parseInt(this.getAttribute('data-product-id'));
                const action = this.getAttribute('data-action');
                if (action === 'void') openVoidItemModal(productId);
                else if (action === 'decrease') updateQuantity(productId, -1);
                else if (action === 'increase') updateQuantity(productId, 1);
            });
        });
    }

    // ============================================================
    // VOID CART ITEM MODAL
    // ============================================================
    let _voidTargetProductId = null;

    function openVoidItemModal(productId) {
        const item = cart.find(i => i.product_id === productId);
        if (!item) return;

        _voidTargetProductId = productId;

        // Populate preview
        document.getElementById('voidItemName').textContent = item.item_name;
        document.getElementById('voidItemQty').textContent = `×${item.quantity}`;
        document.getElementById('voidItemSubtotal').textContent =
            `₱${(parseFloat(item.price) * item.quantity).toFixed(2)}`;

        // Thumbnail
        const imgWrap = document.getElementById('voidItemImg');
        if (item.item_image) {
            imgWrap.innerHTML =
                `<img src="<?= base_url('uploads/products/') ?>${escapeHtml(item.item_image)}"
                      class="w-full h-full object-cover" alt="">`;
        } else {
            imgWrap.innerHTML =
                `<span class="material-symbols-outlined text-gray-300">inventory_2</span>`;
        }

        // Reset form
        document.getElementById('voidItemConfirm').checked = false;
        document.getElementById('voidItemConfirmBtn').disabled = true;

        document.getElementById('voidItemModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeVoidItemModal() {
        document.getElementById('voidItemModal').classList.add('hidden');
        document.body.style.overflow = '';
        _voidTargetProductId = null;
        document.getElementById('barcodeInput').focus();
    }

    function onVoidItemReasonChange() {
        const checked = document.getElementById('voidItemConfirm').checked;
        document.getElementById('voidItemConfirmBtn').disabled = !checked;
    }

    function confirmVoidItem() {
        if (!_voidTargetProductId) return;

        const item = cart.find(i => i.product_id === _voidTargetProductId);
        if (!item) return;

        console.info(`[POS] Cart item voided — ${item.item_name} ×${item.quantity}`);

        closeVoidItemModal();

        // Restore stock in local cache then remove
        const cached = allProducts.find(p => parseInt(p.product_id) === _voidTargetProductId || p.product_id === item.product_id);
        if (cached) {
            cached.stock = parseInt(cached.stock) + item.quantity;
            cached.status = cached.stock <= (parseInt(cached.low_stock_alert) || 10) ? 'low_stock' : 'in_stock';
        }
        cart = cart.filter(i => i.product_id !== item.product_id);
        updateCart();
        showFeedback('success', `"${item.item_name}" removed from cart`);
    }

    // ============================================================
    // SCANNER
    // ============================================================
    async function processBarcode(barcode) {
        if (isProcessing) return;
        isProcessing = true;
        document.getElementById('barcodeInput').value = '';

        try {
            const resp = await fetch('<?= base_url('cashier/barcode/scan') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ..._csrf.headers()
                },
                body: JSON.stringify({
                    barcode
                })
            });
            _csrf.refresh(resp);
            const result = await resp.json();

            if (result.status === 'success' && result.product) addToCart(result.product);
            else if (result.status === 'out_of_stock') showFeedback('warning', `Out of Stock: ${result.product_name || 'Unknown'}`);
            else showFeedback('error', result.message || 'Product not found');
        } catch (err) {
            showFeedback('error', 'Connection error. Please try again.');
        } finally {
            setTimeout(() => {
                isProcessing = false;
            }, 300);
        }
    }

    // ============================================================
    // ARDUINO POLLER
    // ============================================================
    const BarcodePoller = (() => {
        const POLL_MS = 500;
        const DEBOUNCE_MS = 800;
        const ENDPOINT = '<?= base_url('cashier/barcode/latest') ?>';
        let intervalId = null;
        let _lastBarcode = null;
        let _lastScanTime = 0;

        async function poll() {
            try {
                const resp = await fetch(ENDPOINT, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!resp.ok) {
                    if (resp.status === 401) stop();
                    return;
                }
                const data = await resp.json();
                if (data.status === 'empty') return;
                const now = Date.now();
                if (data.barcode === _lastBarcode && (now - _lastScanTime) < DEBOUNCE_MS) return;
                _lastBarcode = data.barcode;
                _lastScanTime = now;
                if (data.status === 'success' && data.product) addToCart(data.product, Math.max(1, parseInt(data.quantity) || 1));
                else if (data.status === 'out_of_stock') showFeedback('warning', `Out of Stock: ${data.product_name || 'Unknown'}`);
                else showFeedback('error', `Product not found: ${data.barcode}`);
            } catch (err) {
                console.debug('[BarcodePoller] poll error:', err.message);
            }
        }

        function start() {
            if (intervalId) return;
            intervalId = setInterval(poll, POLL_MS);
        }

        function stop() {
            clearInterval(intervalId);
            intervalId = null;
        }

        return {
            start,
            stop,
            get lastBarcode() {
                return _lastBarcode;
            },
            set lastBarcode(v) {
                _lastBarcode = null;
                _lastScanTime = 0;
            }
        };
    })();
    BarcodePoller.start();

    // ============================================================
    // MANUAL ENTRY MODAL
    // ============================================================
    function openManualEntry() {
        manualReservationData = null;
        document.getElementById('manualBarcodeInput').value = '';
        document.getElementById('manualBarcodeHint').textContent = 'Type reservation reference number (e.g. RSV-3F2A9B10).';
        document.getElementById('manualBarcodeHint').className = 'text-gray-400 text-xs mt-1.5';
        ['manualNoResult', 'reservationResult'].forEach(id => document.getElementById(id).classList.add('hidden'));
        const btn = document.getElementById('manualAddBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined text-base">shopping_bag</span> Load Reservation';
        document.getElementById('manualEntryModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('manualBarcodeInput').focus(), 100);
    }

    function closeManualEntry() {
        manualReservationData = null;
        document.getElementById('manualEntryModal').classList.add('hidden');
        document.getElementById('barcodeInput').focus();
    }

    function onManualInput() {
        const query = document.getElementById('manualBarcodeInput').value.trim();
        const addBtn = document.getElementById('manualAddBtn');
        manualReservationData = null;
        addBtn.disabled = true;
        addBtn.innerHTML = '<span class="material-symbols-outlined text-base">shopping_bag</span> Load Reservation';
        ['manualNoResult', 'reservationResult'].forEach(id => document.getElementById(id).classList.add('hidden'));

        if (query.length < 3) {
            document.getElementById('manualBarcodeHint').textContent = 'Type reservation reference number.';
            document.getElementById('manualBarcodeHint').className = 'text-gray-400 text-xs mt-1.5';
            return;
        }

        clearTimeout(manualSearchTimeout);
        manualSearchTimeout = setTimeout(() => searchReservationByRef(query), 350);
    }

    function normalizeReservationRef(input) {
        let ref = String(input || '').trim().toUpperCase();
        if (!ref) return '';
        ref = ref.replace(/^RSV[-\s]*/i, '');
        if (!ref) return '';
        return `RSV-${ref}`;
    }

    function searchReservationByRef(ref) {
        const normalizedRef = normalizeReservationRef(ref);
        if (!normalizedRef) return;

        document.getElementById('manualBarcodeHint').textContent = 'Looking up reservation...';
        document.getElementById('manualBarcodeHint').className = 'text-gray-400 text-xs mt-1.5';

        fetch(`<?= base_url('cashier/reservation/ref/') ?>${encodeURIComponent(normalizedRef)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => r.json())
            .then(data => {
                if (data.status !== 'success') {
                    document.getElementById('manualNoResultText').textContent = data.message || 'Reservation not found.';
                    document.getElementById('manualNoResult').classList.remove('hidden');
                    document.getElementById('manualBarcodeHint').textContent = 'Check the reference number and try again.';
                    document.getElementById('manualBarcodeHint').className = 'text-red-500 text-xs mt-1.5';
                    return;
                }
                manualReservationData = data.reservation;
                document.getElementById('manualBarcodeInput').value = data.reservation.reservation_ref || normalizedRef;
                renderReservationResult(data.reservation);
            })
            .catch(() => {
                document.getElementById('manualNoResultText').textContent = 'Could not connect. Please try again.';
                document.getElementById('manualNoResult').classList.remove('hidden');
                document.getElementById('manualBarcodeHint').textContent = 'Connection error.';
                document.getElementById('manualBarcodeHint').className = 'text-red-500 text-xs mt-1.5';
            });
    }

    function renderReservationResult(reservation) {
        const statusLabels = { pending: 'Pending', confirmed: 'Confirmed', ready_to_pickup: 'Ready to Pickup', completed: 'Completed' };
        const paymentOption = String(reservation.payment_option || '').toLowerCase();
        const isFullyPaid = paymentOption === 'full';
        const paidAt = reservation.processed_at || reservation.created_at || '';
        document.getElementById('rsvRef').textContent = reservation.reservation_ref;
        document.getElementById('rsvStatus').textContent = isFullyPaid ? 'Paid' : (statusLabels[reservation.status] || reservation.status);
        document.getElementById('rsvCustomer').textContent = reservation.customer_name || '-';
        document.getElementById('rsvTotal').textContent = 'P' + parseFloat(reservation.total_amount || 0).toFixed(2);

        const paidInfo = document.getElementById('rsvPaidInfo');
        const paidAtEl = document.getElementById('rsvPaidAt');
        if (isFullyPaid && paidInfo && paidAtEl) {
            paidAtEl.textContent = paidAt ? formatReceiptDate(paidAt) : '—';
            paidInfo.classList.remove('hidden');
        } else if (paidInfo) {
            paidInfo.classList.add('hidden');
            if (paidAtEl) paidAtEl.textContent = '';
        }

        currentReservationIsFullyPaid = isFullyPaid;
        currentReservationPaidAt = isFullyPaid ? paidAt : null;
    currentReservationPaymentOption = paymentOption;

        const items = reservation.items || [];
        document.getElementById('rsvItemsList').innerHTML = items.map(item => {
            const product = allProducts.find(p => parseInt(p.product_id) === parseInt(item.product_id));
            const hasStock = product && parseInt(product.stock) >= parseInt(item.quantity);
            return `<div class="flex items-center justify-between text-xs ${hasStock ? '' : 'opacity-60'}">
                <span class="text-gray-700 truncate flex-1">${escapeHtml(item.product_name)}</span>
                <span class="text-gray-400 mx-2 flex-shrink-0">x${item.quantity}</span>
                ${!hasStock ? '<span class="text-red-500 flex-shrink-0 text-[10px] bg-red-50 px-1.5 py-0.5 rounded">low stock</span>' : ''}
            </div>`;
        }).join('');

        document.getElementById('reservationResult').classList.remove('hidden');
        const btn = document.getElementById('manualAddBtn');
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-base">shopping_bag</span> Load to Cart';
        document.getElementById('manualBarcodeHint').textContent = isFullyPaid
            ? `${items.length} reserved item${items.length !== 1 ? 's' : ''} fully paid and ready to load.`
            : `${items.length} reserved item${items.length !== 1 ? 's' : ''} ready to load.`;
        document.getElementById('manualBarcodeHint').className = 'text-emerald-600 text-xs mt-1.5';

        syncPaymentFieldState();
    }

    function submitManualBarcode() {
        const query = document.getElementById('manualBarcodeInput').value.trim();
        if (!query || query.length < 3) {
            document.getElementById('manualBarcodeHint').textContent = 'Please enter at least 3 characters.';
            document.getElementById('manualBarcodeHint').className = 'text-red-500 text-xs mt-1.5';
            document.getElementById('manualBarcodeInput').focus();
            return;
        }

        if (!manualReservationData) {
            searchReservationByRef(query);
            document.getElementById('manualBarcodeHint').textContent = 'Select a ready-to-pickup reservation first.';
            document.getElementById('manualBarcodeHint').className = 'text-amber-600 text-xs mt-1.5';
            return;
        }

        if (manualReservationData) {
            const items = manualReservationData.items || [];
            currentCustomerName = manualReservationData.customer_name || 'Reserved Customer';
            currentCustomerType = 'reservation';
            currentReservationRef = manualReservationData.reservation_ref || null;
            currentReservationPaymentOption = String(manualReservationData.payment_option || '').toLowerCase();
            currentReservationIsFullyPaid = currentReservationPaymentOption === 'full';
            currentReservationPaidAt = currentReservationIsFullyPaid ? (manualReservationData.processed_at || manualReservationData.created_at || null) : null;
            items.forEach(item => {
                const product = allProducts.find(p => parseInt(p.product_id) === parseInt(item.product_id));
                if (product) {
                    addToCart(product, parseInt(item.quantity), {
                        selected_serials: item.serial_numbers,
                    });
                }
            });
            const ref = manualReservationData.reservation_ref;
            syncPaymentFieldState();
            closeManualEntry();
            showFeedback('success', `Reservation ${ref} loaded - ${items.length} item(s) added to cart`);
            return;
        }
    }

    // ============================================================
    // PAYMENT
    // ============================================================
    function getTaxAmount() {
        return cartTotal * TAX_RATE;
    }

    function getGrandTotalAmount() {
        return cartTotal + getTaxAmount();
    }

    function getRequiredPaymentAmount() {
        const grandTotal = getGrandTotalAmount();
        const isPartialReservation = currentCustomerType === 'reservation' && currentReservationPaymentOption === 'partial';

        if (!isPartialReservation) return grandTotal;

        const partialPaid = Number((grandTotal * 0.4).toFixed(2));
        return Number((grandTotal - partialPaid).toFixed(2));
    }

    function syncPaymentFieldState() {
        const paymentInput = document.getElementById('paymentAmount');
        const paymentBadge = document.getElementById('paymentStatusBadge');
        const paymentNote = document.getElementById('paymentLockedNote');
        const partialNote = document.getElementById('partialPaymentNote');
        const isPaidReservation = currentCustomerType === 'reservation' && currentReservationIsFullyPaid;
        const isPartialReservation = currentCustomerType === 'reservation' && currentReservationPaymentOption === 'partial';
        const grandTotal = getGrandTotalAmount();
        const payableTotal = getRequiredPaymentAmount();

        if (!paymentInput) return;

        if (isPaidReservation) {
            paymentInput.disabled = true;
            paymentInput.value = payableTotal > 0 ? payableTotal.toFixed(2) : '0.00';
            if (paymentBadge) paymentBadge.classList.remove('hidden');
            if (paymentNote) {
                paymentNote.classList.remove('hidden');
                paymentNote.innerHTML = `This reservation was fully paid on <strong>${currentReservationPaidAt ? escapeHtml(formatReceiptDate(currentReservationPaidAt)) : '—'}</strong>.`;
            }
            if (partialNote) {
                partialNote.classList.add('hidden');
                partialNote.textContent = '';
            }
        } else {
            paymentInput.disabled = false;
            if (paymentBadge) paymentBadge.classList.add('hidden');
            if (paymentNote) {
                paymentNote.classList.add('hidden');
                paymentNote.textContent = '';
            }

            if (partialNote) {
                if (isPartialReservation && grandTotal > 0) {
                    const partialPaid = Number((grandTotal * 0.4).toFixed(2));
                    const remainingBalance = Number((grandTotal - partialPaid).toFixed(2));
                    partialNote.classList.remove('hidden');
                    partialNote.innerHTML = `Partial Reservation Details:<br>Total: <strong>₱${grandTotal.toFixed(2)}</strong> · Partial (40%): <strong>₱${partialPaid.toFixed(2)}</strong> · Remaining Balance: <strong>₱${remainingBalance.toFixed(2)}</strong>`;
                } else {
                    partialNote.classList.add('hidden');
                    partialNote.textContent = '';
                }
            }
        }
    }

    function calculateChange() {
        syncPaymentFieldState();
        const paid = parseFloat(document.getElementById('paymentAmount').value) || 0;
        const payable = getRequiredPaymentAmount();
        const changeSection = document.getElementById('changeSection');
        const changeDisplay = document.getElementById('changeDisplay');
        const changeLabel = document.getElementById('changeLabel');
        const changeAmount = document.getElementById('changeAmount');

        if (paid > 0 && payable > 0) {
            const change = paid - payable;
            changeAmount.textContent = `₱${Math.abs(change).toFixed(2)}`;
            changeSection.classList.remove('hidden');
            if (change < 0) {
                changeDisplay.className = 'bg-red-50 border border-red-200 rounded-lg p-3';
                changeLabel.className = 'text-red-500 text-sm font-medium';
                changeAmount.className = 'text-red-500 font-bold text-sm';
                changeLabel.textContent = 'Insufficient Amount';
            } else {
                changeDisplay.className = 'bg-emerald-50 border border-emerald-200 rounded-lg p-3';
                changeLabel.className = 'text-emerald-600 text-sm font-medium';
                changeAmount.className = 'text-emerald-600 font-bold text-sm';
                changeLabel.textContent = 'Change';
            }
        } else {
            changeSection.classList.add('hidden');
        }
    }

    // ============================================================
    // CHECKOUT
    // ============================================================
    function formatReceiptDate(dateString) {
        const d = dateString ? new Date(dateString.replace(' ', 'T')) : new Date();
        if (Number.isNaN(d.getTime())) return dateString || '-';

        const pad = v => String(v).padStart(2, '0');
        const day = pad(d.getDate());
        const month = pad(d.getMonth() + 1);
        const year = d.getFullYear();

        let hour = d.getHours();
        const minutes = pad(d.getMinutes());
        const seconds = pad(d.getSeconds());
        const ampm = hour >= 12 ? 'PM' : 'AM';
        hour = hour % 12 || 12;

        return `${day}/${month}/${year} ${pad(hour)}:${minutes}:${seconds} ${ampm}`;
    }

    function openPaymentReceipt(data, soldItems) {
        const subtotal = parseFloat(data.subtotal_amount || 0);
        const tax = parseFloat(data.tax_amount || 0);
        const total = parseFloat(data.total_amount || (subtotal + tax));
        const payment = parseFloat(data.payment_amount || 0);
        const change = parseFloat(data.change_amount || 0);
        const totalItems = soldItems.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);

        document.getElementById('receiptRef').textContent = data.transaction_ref || '-';
        document.getElementById('receiptDate').textContent = formatReceiptDate(data.transaction_date || '');
        document.getElementById('receiptCustomer').textContent = data.customer_name || 'Walk-in Customer';
        document.getElementById('receiptMethod').textContent = String(data.payment_method || '-').replace('_', ' ').toUpperCase();
        document.getElementById('receiptTotalItems').textContent = totalItems;
        document.getElementById('receiptSubTotal').textContent = `P ${subtotal.toFixed(2)}`;
        document.getElementById('receiptTax').textContent = `P ${tax.toFixed(2)}`;
        document.getElementById('receiptTotal').textContent = `P ${total.toFixed(2)}`;
        document.getElementById('receiptPayment').textContent = `P ${payment.toFixed(2)}`;
        document.getElementById('receiptChange').textContent = `P ${change.toFixed(2)}`;

        const tbody = document.getElementById('receiptItemsBody');
        tbody.innerHTML = soldItems.map(item => {
            const qty = parseInt(item.quantity) || 0;
            const price = parseFloat(item.unit_price ?? item.price) || 0;
            const subtotal = parseFloat(item.subtotal) || (qty * price);
            const serials = normalizeSerialNumbers(item.serial_numbers);
            const serialLine = serials.length > 0
                ? `<div class="receipt-item-serial">SN: ${escapeHtml(serials.join(', '))}</div>`
                : '';

            return `
                <div class="receipt-item">
                    <div class="receipt-item-name">${escapeHtml(item.item_name || item.product_name || 'Item')}</div>
                    ${serialLine}
                    <div class="receipt-item-meta">
                        <span>x${qty}</span>
                        <span>P ${price.toFixed(2)}</span>
                        <span>P ${subtotal.toFixed(2)}</span>
                    </div>
                </div>
            `;
        }).join('');

        document.getElementById('paymentReceiptModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePaymentReceipt() {
        document.getElementById('paymentReceiptModal').classList.add('hidden');
        document.body.style.overflow = '';
        document.getElementById('barcodeInput')?.focus();
    }

    function printPaymentReceipt() {
        const printContents = document.getElementById('paymentReceiptPrintArea').innerHTML;
        const receiptWindow = window.open('', '_blank', 'width=420,height=780');
        if (!receiptWindow) return;

        receiptWindow.document.write(`
            <html>
                <head>
                    <title>Receipt</title>
                    <style>
                        @page { size: 80mm auto; margin: 6mm; }
                        body { margin: 0; color: #111; background: #fff; }
                        .receipt-paper {
                            width: 72mm;
                            margin: 0 auto;
                            font-family: "Courier New", Courier, monospace;
                            font-size: 12px;
                            line-height: 1.3;
                            border: 1px dashed #111;
                            padding: 6px 8px 10px;
                            box-sizing: border-box;
                        }
                        .receipt-center { text-align: center; }
                        .receipt-strong { font-weight: 700; }
                        .receipt-xs { font-size: 11px; }
                        .receipt-sep { border-top: 1px dashed #111; margin: 8px 0; }
                        .receipt-row { display: flex; justify-content: space-between; gap: 8px; }
                        .receipt-item { margin-bottom: 6px; }
                        .receipt-item-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                        .receipt-item-serial { font-size: 11px; color: #374151; margin: 2px 0 3px; line-height: 1.25; word-break: break-word; }
                        .receipt-item-meta { display: grid; grid-template-columns: 1fr auto auto; gap: 8px; }
                        .receipt-item-meta span:nth-child(2), .receipt-item-meta span:nth-child(3) { min-width: 68px; text-align: right; }
                        .receipt-footer { margin-top: 10px; text-align: center; letter-spacing: 1px; }
                    </style>
                </head>
                <body>${printContents}</body>
            </html>
        `);
        receiptWindow.document.close();
        receiptWindow.focus();
        receiptWindow.print();
    }

    async function completeTransaction() {
        syncPaymentFieldState();
        const paymentAmount = parseFloat(document.getElementById('paymentAmount').value) || 0;
        const paymentMethod = document.getElementById('paymentMethod').value;
        const payableTotal = getRequiredPaymentAmount();
        const isPartialReservation = currentCustomerType === 'reservation' && currentReservationPaymentOption === 'partial';

        if (cart.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Cart is empty',
                text: 'Please add items to cart',
                confirmButtonColor: '#10b981',
                background: '#fff',
                color: '#1a1a1a'
            });
            return;
        }
        if (paymentAmount < payableTotal) {
            Swal.fire({
                icon: 'error',
                title: 'Insufficient payment',
                                html: `<p class="text-sm text-gray-400 mt-2">${isPartialReservation ? 'Required Remaining Balance' : 'Required'}: <strong class="text-[#1a1a1a]">₱${payableTotal.toFixed(2)}</strong></p>
                       <p class="text-sm text-gray-400">Provided: <strong class="text-red-500">₱${paymentAmount.toFixed(2)}</strong></p>
                  <p class="text-sm text-red-500 mt-3">Insufficient Amount: ₱${(payableTotal - paymentAmount).toFixed(2)}</p>`,
                confirmButtonColor: '#10b981',
                background: '#fff',
                color: '#1a1a1a'
            });
            document.getElementById('paymentAmount').focus();
            return;
        }

        const checkoutBtn = document.getElementById('checkoutBtn');
        checkoutBtn.disabled = true;
        Swal.fire({
            title: 'Processing…',
            text: 'Please wait',
            allowOutsideClick: false,
            background: '#fff',
            color: '#1a1a1a',
            didOpen: () => Swal.showLoading()
        });

        try {
            const soldItemsFallback = cart.map(item => ({
                item_name: item.item_name,
                product_name: item.product_name,
                quantity: item.quantity,
                price: item.price,
                subtotal: (parseFloat(item.price) || 0) * (parseInt(item.quantity) || 0),
                serial_numbers: getSerialPoolForItem(item).slice(0, Math.max(0, parseInt(item.quantity) || 0)),
            }));

            const resp = await fetch('<?= base_url('cashier/pos/process') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ..._csrf.headers()
                },
                body: JSON.stringify({
                    cart,
                    payment_amount: paymentAmount,
                    payment_method: paymentMethod,
                    customer_name: currentCustomerName,
                    customer_type: currentCustomerType,
                    reservation_ref: currentReservationRef
                })
            });
            _csrf.refresh(resp);
            const result = await resp.json();

            if (result.status === 'success') {
                Swal.close();

                try {
                    localStorage.setItem('cashier_reservations_refresh_at', String(Date.now()));
                } catch (e) {}

                const soldItems = Array.isArray(result?.data?.sold_items)
                    ? result.data.sold_items
                    : soldItemsFallback;

                openPaymentReceipt(result.data, soldItems);

                cart = [];
                currentCustomerName = 'Walk-in Customer';
                currentCustomerType = 'walk_in';
                currentReservationRef = null;
                currentReservationPaidAt = null;
                currentReservationIsFullyPaid = false;
                currentReservationPaymentOption = null;
                clearSavedCart();
                document.getElementById('paymentAmount').value = '';
                document.getElementById('paymentMethod').value = 'cash';
                syncPaymentFieldState();
                updateCart();
                BarcodePoller.lastBarcode = null;
                refreshProductCache();
                switchTab('cart'); // Go back to cart tab after checkout
                document.getElementById('barcodeInput').focus();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Transaction failed',
                    text: result.message || 'Please try again.',
                    confirmButtonColor: '#10b981',
                    background: '#fff',
                    color: '#1a1a1a'
                });
                checkoutBtn.disabled = false;
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Connection error',
                text: 'Please check your connection and try again.',
                confirmButtonColor: '#10b981',
                background: '#fff',
                color: '#1a1a1a'
            });
            console.error('[POS] Transaction error:', err);
            checkoutBtn.disabled = false;
        }
    }

    // ============================================================
    // FEEDBACK TOAST
    // ============================================================
    function showFeedback(type, message) {
        const feedback = document.getElementById('scanFeedback');
        const cfg = {
            success: {
                icon: 'check_circle',
                cls: 'bg-emerald-50 border-emerald-200 text-emerald-600'
            },
            warning: {
                icon: 'warning',
                cls: 'bg-amber-50 border-amber-200 text-amber-600'
            },
            error: {
                icon: 'error',
                cls: 'bg-red-50 border-red-200 text-red-500'
            }
        };
        const {
            icon,
            cls
        } = cfg[type] ?? cfg.error;
        feedback.className = `border rounded-lg p-3 ${cls}`;
        feedback.innerHTML = `<div class="flex items-center gap-2"><span class="material-symbols-outlined text-base">${icon}</span><p class="text-xs font-medium">${escapeHtml(message)}</p></div>`;
        feedback.classList.remove('hidden');
        setTimeout(() => feedback.classList.add('hidden'), 3000);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = String(text ?? '');
        return div.innerHTML;
    }

    // ============================================================
    // EVENT LISTENERS
    // ============================================================
    document.getElementById('paymentAmount')?.addEventListener('input', calculateChange);

    document.getElementById('barcodeInput')?.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        e.stopPropagation();
        const barcode = this.value.trim();
        if (!barcode) return;
        if (barcode.length < 3) {
            showFeedback('warning', 'Barcode too short (min 3 characters)');
            this.select();
            return;
        }
        processBarcode(barcode);
    });

    document.getElementById('manualBarcodeInput')?.addEventListener('input', onManualInput);
    document.getElementById('manualBarcodeInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitManualBarcode();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!document.getElementById('paymentReceiptModal').classList.contains('hidden')) {
                closePaymentReceipt();
                return;
            }
            if (!document.getElementById('voidItemModal').classList.contains('hidden')) {
                closeVoidItemModal();
                return;
            }
            if (!document.getElementById('manualEntryModal').classList.contains('hidden')) {
                closeManualEntry();
                return;
            }
            if (cart.length > 0) clearCart();
        }
        if (e.key === 'F2') {
            e.preventDefault();
            document.getElementById('paymentAmount')?.focus();
        }
        if (e.key === 'F3') {
            e.preventDefault();
            openManualEntry();
        }
        if (e.key === 'F9') {
            e.preventDefault();
            if (cart.length > 0 && !document.getElementById('checkoutBtn').disabled) completeTransaction();
        }
    });

    document.addEventListener('click', function(e) {
        const voidModal = document.getElementById('voidItemModal');
        const manualModal = document.getElementById('manualEntryModal');
        const receiptModal = document.getElementById('paymentReceiptModal');
        const anyModalOpen = !voidModal.classList.contains('hidden') || !manualModal.classList.contains('hidden') || !receiptModal.classList.contains('hidden');
        if (!anyModalOpen && !e.target.matches('input, button, select, textarea')) {
            document.getElementById('barcodeInput')?.focus();
        }
    });

    // Restore cart from sessionStorage
    if (cart.length > 0) updateCart();

    document.getElementById('barcodeInput')?.focus();
</script>
<?= $this->endSection() ?>