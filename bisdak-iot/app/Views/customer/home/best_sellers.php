<!-- BEGIN: Best Sellers Section -->
<section class="py-16 px-4 max-w-7xl mx-auto">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tight">Best Sellers</h2>
            <p class="text-xs text-gray-500 uppercase">Pinaka-sikat nga mga Product sa shop.</p>
        </div>
    </div>

    <?php if (!empty($bestSellers)): ?>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <?php foreach ($bestSellers as $product): ?>
        <div class="bg-white border border-gray-200 p-3 hover:shadow-lg transition-shadow fade-up-card">
            <a href="<?= base_url('customer/product/' . $product['product_id']) ?>" class="block">
                <div class="product-image-container bg-gray-50 mb-3 relative overflow-hidden">
                    <span class="absolute top-2 left-2 bg-black text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">🔥 Best Seller</span>
                    <?php if ($product['status'] === 'low_stock'): ?>
                        <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">Low Stock</span>
                    <?php elseif ($product['status'] === 'out_of_stock'): ?>
                        <span class="absolute top-2 right-2 bg-gray-700 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">Sold Out</span>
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
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p class="text-center text-gray-400 text-sm py-8">No best sellers yet.</p>
    <?php endif; ?>
</section>
<!-- END: Best Sellers Section -->
