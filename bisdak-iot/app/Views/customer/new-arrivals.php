<?= $this->extend('layouts/web_main') ?>

<?= $this->section('title') ?>New Arrivals<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- BEGIN: New Arrivals Page -->
<section class="py-12 px-4 max-w-7xl mx-auto">

    <!-- Breadcrumb -->
    <nav class="mt-1 mb-6">
        <ol class="flex items-center gap-1.5 text-[12px] uppercase font-bold tracking-widest text-gray-400">
            <li><a href="<?= base_url('/') ?>" class="hover:text-black transition-colors">Home</a></li>
            <li>/</li>
            <li class="text-black">New Arrivals</li>
        </ol>
    </nav>

    <!-- Banner -->
    <div class="w-full mb-8 overflow-hidden">
        <img src="<?= base_url('image/logo.jpg') ?>" alt="New Arrivals Banner" class="w-full object-cover" style="max-height:220px;">
    </div>

    <div class="flex items-end justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl sm:text-4xl font-black uppercase tracking-tight">New Arrivals</h1>
            <p class="text-xs text-gray-500 uppercase">Latest products added to Bisdak Vape Shop.</p>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="text-center py-24 border border-gray-100">
            <p class="text-gray-400 uppercase tracking-widest text-sm">No new arrivals at the moment.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($products as $product): ?>
                <div class="bg-white border border-gray-200 p-3 hover:shadow-lg transition-shadow">
                    <a href="<?= base_url('customer/product/' . $product['product_id']) ?>" class="block">
                        <div class="bg-gray-50 mb-3 relative overflow-hidden" style="aspect-ratio:1/1">
                            <span class="absolute top-2 left-2 text-emerald-500 text-[8px] px-2 py-0.5 uppercase font-bold z-10 bg-white/90 rounded-full">New</span>
                            <?php if ($product['status'] === 'low_stock'): ?>
                                <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10 rounded-full">Low Stock</span>
                            <?php endif; ?>
                            <img
                                src="<?= !empty($product['item_image']) ? base_url('uploads/products/' . esc($product['item_image'])) : 'https://placehold.co/400x400/e5e7eb/9ca3af?text=No+Image' ?>"
                                alt="<?= esc($product['item_name']) ?>"
                                class="w-full h-full object-cover" />
                        </div>
                    </a>

                    <?php if (!empty($product['brand'])): ?>
                        <p class="text-[9px] uppercase font-bold text-gray-400 tracking-widest text-center"><?= esc($product['brand']) ?></p>
                    <?php endif; ?>

                    <a href="<?= base_url('customer/product/' . $product['product_id']) ?>">
                        <h3 class="text-[11px] font-bold uppercase truncate mt-0.5 hover:underline text-center"><?= esc($product['item_name']) ?></h3>
                    </a>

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
    <?php endif; ?>

</section>
<!-- END: New Arrivals Page -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
<?= $this->endSection() ?>