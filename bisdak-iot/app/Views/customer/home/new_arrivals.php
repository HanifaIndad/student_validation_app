<!-- BEGIN: New Arrival Section -->
<section class="py-16 px-4 max-w-7xl mx-auto bg-gray-50">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tight">New Arrival</h2>
            <p class="text-xs text-gray-500 uppercase">Pinakabag-o nga mga Product sa shop.</p>
        </div>
        <a class="text-[11px] font-bold uppercase tracking-widest border-b border-black" href="<?= base_url('shop/new') ?>">View All</a>
    </div>

    <?php if (!empty($newArrivals)): ?>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <?php foreach ($newArrivals as $product): ?>
        <div class="bg-white border border-gray-200 p-3 hover:shadow-lg transition-shadow fade-up-card">
            <a href="<?= base_url('customer/product/' . $product['product_id']) ?>" class="block">
            <div class="product-image-container bg-gray-50 mb-3 relative overflow-hidden">
                <span class="absolute top-2 left-2 text-emerald-500 text-[12px] uppercase font-bold z-10">New</span>
                <?php if ($product['status'] === 'low_stock'): ?>
                    <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">Low Stock</span>
                <?php endif; ?>
                <img
                    alt="<?= esc($product['item_name']) ?>"
                    class="w-full h-full object-cover"
                    src="<?= !empty($product['item_image'])
                        ? base_url('uploads/products/' . esc($product['item_image']))
                        : 'https://placehold.co/400x400/e5e7eb/9ca3af?text=No+Image' ?>"
                />
            </div>
            </a>
            <a href="<?= base_url('customer/product/' . $product['product_id']) ?>">
                <h3 class="text-[11px] font-bold uppercase truncate hover:underline text-center" title="<?= esc($product['item_name']) ?>"><?= esc($product['item_name']) ?></h3>
            </a>
            <?php if (!empty($product['brand'])): ?>
                <p class="text-[9px] text-gray-400 uppercase truncate text-center"><?= esc($product['brand']) ?></p>
            <?php endif; ?>
            <p class="text-sm font-black mt-1 text-center">₱<?= number_format($product['price'], 2) ?></p>
            <button
                type="button"
                class="reserve-now-btn mt-2 w-full text-[10px] uppercase font-bold bg-black text-white py-2 hover:bg-gray-800 transition-colors"
                data-product-id="<?= (int) $product['product_id'] ?>">
                Reserve Now
            </button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="text-center text-gray-400 text-sm py-8">No new arrivals at the moment.</p>
    <?php endif; ?>
</section>
<!-- END: New Arrival Section -->

<script>
(function () {
    async function reserveProduct(productId) {
        const csrf = getCsrf();
        const res = await fetch('<?= base_url('cart/add') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf.value,
            },
            body: `product_id=${encodeURIComponent(productId)}&qty=1&${csrf.name}=${encodeURIComponent(csrf.value)}`,
        });

        return res.json();
    }

    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.reserve-now-btn');
        if (!btn) return;

        e.preventDefault();
        if (btn.disabled) return;

        const productId = btn.dataset.productId;
        if (!productId) return;

        const original = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Reserving...';

        try {
            const data = await reserveProduct(productId);
            if (!data.success) {
                throw new Error(data.message || 'Unable to reserve item.');
            }

            btn.textContent = 'Reserved!';
            btn.classList.add('bg-emerald-600');
            btn.classList.remove('bg-black');

            if (typeof updateCartBadge === 'function' && typeof data.cart_count !== 'undefined') {
                updateCartBadge(data.cart_count);
            }

            setTimeout(() => {
                btn.textContent = original;
                btn.classList.remove('bg-emerald-600');
                btn.classList.add('bg-black');
                btn.disabled = false;
            }, 1500);
        } catch (err) {
            btn.textContent = original;
            btn.disabled = false;
            Swal.fire({
                icon: 'error',
                title: 'Reserve Failed',
                text: String(err.message || 'Something went wrong.'),
                confirmButtonColor: '#111827',
            });
        }
    });
})();
</script>
