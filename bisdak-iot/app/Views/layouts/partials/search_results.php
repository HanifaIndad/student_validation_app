<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Search Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black mb-2">Search Results</h1>
        <p class="text-gray-600">
            <?php if (!empty($query)): ?>
                Showing results for "<span class="font-bold text-black"><?= esc($query) ?></span>" 
                <span class="text-sm">(<?= $resultCount ?> <?= $resultCount === 1 ? 'result' : 'results' ?> found)</span>
            <?php else: ?>
                Enter a search term to find products
            <?php endif; ?>
        </p>
    </div>

    <!-- Results Grid -->
    <?php if (!empty($results)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($results as $product): ?>
                <a href="<?= base_url('customer/product/' . $product['product_id']) ?>" class="group">
                    <div class="bg-gray-100 aspect-square rounded-lg overflow-hidden mb-4 flex items-center justify-center">
                        <?php if (!empty($product['item_image'])): ?>
                            <img 
                                src="<?= base_url('uploads/products/' . $product['item_image']) ?>" 
                                alt="<?= esc($product['item_name']) ?>"
                                class="w-full h-full object-contain group-hover:scale-105 transition-transform" />
                        <?php else: ?>
                            <div class="text-gray-400">
                                <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-bold text-sm text-black group-hover:text-gray-600 line-clamp-2 mb-2">
                        <?= esc($product['item_name']) ?>
                    </h3>
                    <p class="text-lg font-bold text-black">
                        ₱<?= number_format($product['price'], 2) ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php elseif (!empty($query)): ?>
        <!-- No Results State -->
        <div class="text-center py-12">
            <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
            <h2 class="text-xl font-bold text-gray-600 mb-2">No products found</h2>
            <p class="text-gray-500 mb-6">Try searching with different keywords or browse our categories.</p>
            <a href="<?= base_url('customer/homepage') ?>" class="inline-block px-6 py-2 bg-black text-white font-bold rounded-lg hover:bg-gray-800 transition-colors">
                Back to Home
            </a>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Use the search bar to find products</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
