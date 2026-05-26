<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= trim($this->renderSection('title')) ?: 'Bisdak Vape Shop' ?> | Bisdak Vape Shop</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style data-purpose="typography">
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
        }
    </style>
    <style data-purpose="custom-styling">
        .btn-transition {
            transition: all 0.3s ease;
        }

        .product-image-container {
            aspect-ratio: 1 / 1;
        }

        .input-bisdak {
            border: 1px solid #000;
            border-radius: 0;
        }

        .input-bisdak:focus {
            box-shadow: 0 0 0 1px #000;
            border-color: #000;
            outline: none;
        }
    </style>
    <?= $this->renderSection('styles') ?>
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-value" content="<?= csrf_hash() ?>">
</head>

<body class="bg-white text-black antialiased">

    <?= $this->include('layouts/partials/banner') ?>
    <?= $this->include('layouts/partials/header') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layouts/partials/footer') ?>
    <?= $this->include('layouts/partials/cart_drawer') ?>

    <?= $this->renderSection('scripts') ?>

    <script>
        // Global cart badge updater — used by all pages
        function updateCartBadge(count) {
            const badge = document.getElementById('cartBadge');
            if (!badge) return;
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        // Read CSRF token from cookie (most reliable for cookie-based CSRF)
        function getCsrf() {
            const name = '<?= csrf_token() ?>';
            const cookieName = 'csrf_cookie_name';
            const value = document.cookie
                .split('; ')
                .find(c => c.startsWith(cookieName + '='))
                ?.split('=')[1] || '';
            return { name, value };
        }

        /* ====== Cart Drawer Logic ====== */
        const cartDrawer        = document.getElementById('cartDrawer');
        const cartDrawerOverlay = document.getElementById('cartDrawerOverlay');
        const cartDrawerBody    = document.getElementById('cartDrawerBody');
        const cartDrawerFooter  = document.getElementById('cartDrawerFooter');
        const drawerSubtotal    = document.getElementById('drawerSubtotal');
        const drawerTax         = document.getElementById('drawerTax');
        const drawerTotal       = document.getElementById('drawerTotal');

        function openCartDrawer() {
            cartDrawerOverlay.classList.remove('hidden');
            requestAnimationFrame(() => {
                cartDrawerOverlay.classList.add('opacity-100');
                cartDrawerOverlay.classList.remove('opacity-0');
                cartDrawer.classList.remove('translate-x-full');
            });
            document.body.style.overflow = 'hidden';
            loadCartDrawer();
        }

        function closeCartDrawer() {
            cartDrawer.classList.add('translate-x-full');
            cartDrawerOverlay.classList.remove('opacity-100');
            cartDrawerOverlay.classList.add('opacity-0');
            setTimeout(() => {
                cartDrawerOverlay.classList.add('hidden');
            }, 300);
            document.body.style.overflow = '';
        }

        document.getElementById('openCartDrawer')?.addEventListener('click', openCartDrawer);
        document.getElementById('closeCartDrawer')?.addEventListener('click', closeCartDrawer);
        cartDrawerOverlay?.addEventListener('click', closeCartDrawer);

        function loadCartDrawer() {
            fetch('<?= base_url("cart/data") ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => renderDrawer(data));
        }

        function renderDrawer(data) {
            if (!data.cart || Object.keys(data.cart).length === 0) {
                cartDrawerBody.innerHTML = `
                    <div class="flex flex-col items-center justify-center h-full text-center">
                        <svg class="h-10 w-10 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        </svg>
                        <p class="text-gray-400 uppercase tracking-widest text-[10px] font-bold">Your cart is empty</p>
                    </div>`;
                cartDrawerFooter.classList.add('hidden');
                return;
            }

            let html = '';
            for (const [id, item] of Object.entries(data.cart)) {
                const imgSrc = item.image
                    ? '<?= base_url("uploads/products/") ?>' + item.image
                    : 'https://placehold.co/64x64/e5e7eb/9ca3af?text=No+Image';
                const variants = [];
                if (item.selected_color) variants.push(`Color: ${item.selected_color}`);
                if (item.selected_flavor) variants.push(`Flavor: ${item.selected_flavor}`);
                if (item.selected_nicotine) variants.push(`Nicotine: ${item.selected_nicotine}`);
                const variantHtml = variants.length
                    ? `<p class="text-[10px] uppercase text-gray-500 mt-1">${variants.join(' · ')}</p>`
                    : '';
                html += `
                <div class="flex gap-3 py-3 border-b border-gray-100 drawer-row" data-id="${id}">
                    <div class="w-14 h-14 bg-gray-50 flex-shrink-0 overflow-hidden">
                        <img src="${imgSrc}" alt="" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-[11px] font-bold uppercase truncate">${item.name}</h4>
                        ${variantHtml}
                        <p class="text-xs font-black mt-0.5">₱${parseFloat(item.price).toFixed(2)}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <button class="drawer-qty w-5 h-5 border border-gray-300 text-[10px] font-bold hover:bg-black hover:text-white btn-transition" data-id="${id}" data-action="decrease">−</button>
                            <span class="text-[11px] font-bold">${item.qty}</span>
                            <button class="drawer-qty w-5 h-5 border border-gray-300 text-[10px] font-bold hover:bg-black hover:text-white btn-transition" data-id="${id}" data-action="increase">+</button>
                        </div>
                    </div>
                    <button class="drawer-remove self-start text-gray-300 hover:text-red-500 btn-transition" data-id="${id}" aria-label="Remove">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </button>
                </div>`;
            }
            cartDrawerBody.innerHTML = html;
            const subtotal = parseFloat(String(data.total).replace(/,/g, '')) || 0;
            const tax = subtotal * 0.12;
            const grandTotal = subtotal + tax;

            if (drawerSubtotal) {
                drawerSubtotal.textContent = '₱' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            if (drawerTax) {
                drawerTax.textContent = '₱' + tax.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            drawerTotal.textContent = '₱' + grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            cartDrawerFooter.classList.remove('hidden');
            updateCartBadge(data.cart_count);

            // Bind qty buttons
            cartDrawerBody.querySelectorAll('.drawer-qty').forEach(btn => {
                btn.addEventListener('click', function () {
                    const pid = this.dataset.id;
                    const row = cartDrawerBody.querySelector(`.drawer-row[data-id="${pid}"]`);
                    const qtyEl = row.querySelector('span');
                    let cur = parseInt(qtyEl.textContent, 10);
                    const newQty = this.dataset.action === 'increase' ? cur + 1 : Math.max(0, cur - 1);

                    drawerPost('<?= base_url("cart/update") ?>', `cart_key=${encodeURIComponent(pid)}&qty=${newQty}`);
                });
            });

            // Bind remove buttons
            cartDrawerBody.querySelectorAll('.drawer-remove').forEach(btn => {
                btn.addEventListener('click', function () {
                    drawerPost('<?= base_url("cart/remove") ?>', `cart_key=${encodeURIComponent(this.dataset.id)}`);
                });
            });
        }

        function drawerPost(url, body) {
            const csrf = getCsrf();
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf.value
                },
                body: body + `&${csrf.name}=${encodeURIComponent(csrf.value)}`
            })
            .then(r => r.json())
            .then(() => loadCartDrawer());
        }

        document.getElementById('drawerClearBtn')?.addEventListener('click', async function () {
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
            drawerPost('<?= base_url("cart/clear") ?>', '');
        });
    </script>

    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn"
        onclick="window.scrollTo({top:0,behavior:'smooth'})"
        class="fixed bottom-6 right-6 z-50 bg-black text-white w-11 h-11 flex items-center justify-center shadow-lg opacity-0 pointer-events-none transition-all duration-300 hover:bg-gray-800"
        aria-label="Scroll to top">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>
    <script>
        const _scrollBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                _scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
                _scrollBtn.classList.add('opacity-100');
            } else {
                _scrollBtn.classList.add('opacity-0', 'pointer-events-none');
                _scrollBtn.classList.remove('opacity-100');
            }
        });
    </script>
</body>

</html>