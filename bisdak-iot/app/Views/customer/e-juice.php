<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<!-- BEGIN: E-Juice Page -->
<section class="py-12 px-4 max-w-7xl mx-auto">

    <!-- Breadcrumb -->
    <nav class="mt-1 mb-6">
        <ol class="flex items-center gap-1.5 text-[12px] uppercase font-bold tracking-widest text-gray-400">
            <li><a href="<?= base_url('/') ?>" class="hover:text-black transition-colors">Home</a></li>
            <li>/</li>
            <li class="text-black">All E-Liquids</li>
        </ol>
    </nav>

    <!-- Banner -->
    <div class="w-full mb-8 overflow-hidden">
        <img src="<?= base_url('image/e-liquids.webp') ?>" alt="E-Liquids Banner" class="w-full object-cover" style="max-height:220px;">
    </div>


    <?php if (empty($products)): ?>
        <div class="text-center py-24 border border-gray-100">
            <p class="text-gray-400 uppercase tracking-widest text-sm">No products available at the moment.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($products as $product): ?>
                <div class="bg-white border border-gray-200 p-3 hover:shadow-lg transition-shadow">

                    <!-- Product Image -->
                    <a href="<?= base_url('customer/product/' . $product['product_id']) ?>" class="block">
                    <div class="bg-gray-50 mb-3 relative overflow-hidden" style="aspect-ratio:1/1">
                        <?php if ($product['status'] === 'out_of_stock'): ?>
                            <span class="absolute top-2 left-2 bg-black text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">
                                Sold Out
                            </span>
                        <?php elseif ($product['status'] === 'low_stock'): ?>
                            <span class="absolute top-2 left-2 bg-yellow-600 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">
                                Low Stock
                            </span>
                        <?php endif; ?>

                        <img
                            src="<?= !empty($product['item_image']) ? base_url('uploads/products/' . esc($product['item_image'])) : 'https://placehold.co/400x400/e5e7eb/9ca3af?text=No+Image' ?>"
                            alt="<?= esc($product['item_name']) ?>"
                            class="w-full h-full object-cover" />
                    </div>
                    </a>

                    <!-- Brand -->
                    <?php if (!empty($product['brand'])): ?>
                        <p class="text-[9px] uppercase font-bold text-gray-400 tracking-widest text-center"><?= esc($product['brand']) ?></p>
                    <?php endif; ?>

                    <!-- Name -->
                    <a href="<?= base_url('customer/product/' . $product['product_id']) ?>">
                        <h3 class="text-[12px] font-bold uppercase truncate mt-0.5 hover:underline text-center"><?= esc($product['item_name']) ?></h3>
                    </a>

                    <!-- Price -->
                    <p class="text-sm font-black mt-1 text-center">₱<?= number_format($product['price'], 2) ?></p>

                    <!-- Actions removed - reserve on product detail page -->
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>
<!-- END: E-Juice Page -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>