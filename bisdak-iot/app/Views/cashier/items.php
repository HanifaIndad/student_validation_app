<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ─────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Products</h1>
        <p class="text-sm text-gray-600 mt-0.5">Browse all available products at <span
                class="font-semibold text-gray-800">Bisdak Vape Shop</span>.</p>
    </div>
    <div class="flex items-center gap-2">
        <span id="productCount"
            class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-lg">
            <?= count($products ?? []) ?> product<?= count($products ?? []) !== 1 ? 's' : '' ?>
        </span>
    </div>
</div>

<!-- ── Filters ──────────────────────────────────────────────────── -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 mb-5">
    <div class="flex flex-wrap items-center gap-3">
        <!-- Category -->
        <div class="flex items-center gap-2">
            <label for="categoryFilter"
                class="text-gray-500 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">Category</label>
            <select id="categoryFilter"
                class="border border-gray-200 rounded-lg text-gray-700 text-xs px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition-all bg-white">
                <option value="">All Categories</option>
                <?php if (isset($categories) && !empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['category_id'] ?>"><?= esc($category['category_name']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Status Pills -->
        <div class="flex items-center gap-1.5">
            <label class="text-gray-500 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">Status</label>
            <button onclick="setStatus('')" data-status=""
                class="status-pill active   px-3 py-1.5 rounded-full text-[11px] font-bold uppercase transition-all border">All</button>
            <button onclick="setStatus('in_stock')" data-status="in_stock"
                class="status-pill px-3 py-1.5 rounded-full text-[11px] font-bold uppercase transition-all border">In
                Stock</button>
            <button onclick="setStatus('low_stock')" data-status="low_stock"
                class="status-pill px-3 py-1.5 rounded-full text-[11px] font-bold uppercase transition-all border">Low
                Stock</button>
            <button onclick="setStatus('out_of_stock')" data-status="out_of_stock"
                class="status-pill px-3 py-1.5 rounded-full text-[11px] font-bold uppercase transition-all border">Out</button>
        </div>

        <!-- Search -->
        <div class="flex items-center gap-2 flex-1 min-w-[180px]">
            <div class="relative flex-1">
                <span
                    class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 text-base">search</span>
                <input id="productSearch" type="text" placeholder="Search by name or brand…"
                    class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 transition-all bg-white">
            </div>
        </div>
    </div>
</div>

<!-- ── Products Grid ────────────────────────────────────────────── -->
<div id="productsGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:border-emerald-300 transition-all cursor-pointer group"
                data-category="<?= $product['category_id'] ?>" data-status="<?= $product['status'] ?>"
                data-name="<?= strtolower(esc((string) $product['item_name'])) ?>"
                data-brand="<?= strtolower(esc((string) ($product['brand'] ?? ''))) ?>"
                onclick='showProductDetails(<?= htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8') ?>)'>

                <!-- Product Image -->
                <div class="relative overflow-hidden">
                    <?php if (!empty($product['item_image'])): ?>
                        <img src="<?= base_url('uploads/products/' . $product['item_image']) ?>"
                            alt="<?= esc($product['item_name']) ?>"
                            class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                    <?php else: ?>
                        <div class="w-full h-32 bg-gray-50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-5xl text-gray-300">inventory_2</span>
                        </div>
                    <?php endif; ?>

                    <!-- Status Badge -->
                    <div class="absolute top-2 left-2">
                        <?php if ($product['status'] === 'out_of_stock'): ?>
                            <span
                                class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-red-500 text-white shadow">OUT</span>
                        <?php elseif ($product['status'] === 'low_stock'): ?>
                            <span
                                class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-amber-400 text-amber-900 shadow">LOW</span>
                        <?php else: ?>
                            <span
                                class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-emerald-500 text-white shadow">IN
                                STOCK</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="p-2.5">
                    <h3 class="text-[#1a1a1a] font-bold text-xs leading-tight line-clamp-2 mb-0.5">
                        <?= esc($product['item_name']) ?>
                    </h3>
                    <?php if (!empty($product['brand'])): ?>
                        <p class="text-gray-400 text-[10px] mb-1"><?= esc($product['brand']) ?></p>
                    <?php endif; ?>

                    <!-- Specs -->
                    <?php if (!empty($product['ml'])): ?>
                        <p class="text-gray-500 text-[10px]"><span class="text-emerald-500">·</span> <?= esc($product['ml']) ?>ml
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($product['puff_count'])): ?>
                        <p class="text-gray-500 text-[10px]"><span class="text-emerald-500">·</span>
                            <?= esc($product['puff_count']) ?> puffs</p>
                    <?php endif; ?>

                    <!-- Price + stock -->
                    <div class="flex items-end justify-between mt-2 pt-2 border-t border-gray-100">
                        <div>
                            <p class="text-emerald-600 font-extrabold text-sm leading-none">
                                ₱<?= number_format($product['price'], 2) ?></p>
                            <p class="text-gray-400 text-[10px] mt-0.5"><?= $product['stock'] ?> left</p>
                        </div>
                        <span
                            class="px-1.5 py-0.5 bg-gray-100 text-gray-500 text-[9px] font-semibold uppercase rounded-full leading-tight"><?= esc($product['category_name']) ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full bg-white border border-gray-200 rounded-xl p-12 text-center shadow-sm">
            <span class="material-symbols-outlined text-6xl text-gray-300 block mb-3">inventory_2</span>
            <p class="text-gray-500 font-semibold">No products available</p>
        </div>
    <?php endif; ?>
</div>

<!-- No search results -->
<div id="noResults" class="hidden bg-white border border-gray-200 rounded-xl p-12 text-center shadow-sm">
    <span class="material-symbols-outlined text-6xl text-gray-300 block mb-3">search_off</span>
    <p class="text-gray-600 font-semibold mb-1">No products found</p>
    <p class="text-gray-400 text-sm">Try adjusting your filters or search term</p>
</div>

<!-- ── Product Details Modal ─────────────────────────────────────── -->
<div id="productModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 bg-emerald-50 border border-emerald-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-emerald-500 text-lg">inventory_2</span>
                </div>
                <h2 class="text-base font-extrabold text-[#1a1a1a] uppercase tracking-wide">Product Details</h2>
            </div>
            <button onclick="closeModal()"
                class="w-9 h-9 rounded-lg border border-gray-200 hover:bg-red-50 hover:border-red-300 text-gray-400 hover:text-red-500 transition-all flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>
        <!-- Modal Body -->
        <div id="modalContent" class="flex-1 overflow-y-auto p-6">
            <!-- Populated by JS -->
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .status-pill {
        background: #f3f4f6;
        color: #6b7280;
        border-color: #e5e7eb;
    }

    .status-pill.active {
        background: #10b981;
        color: #fff;
        border-color: #10b981;
    }

    .status-pill:not(.active):hover {
        background: #e5e7eb;
    }
</style>
<script>
    let currentStatus = '';

    function setStatus(val) {
        currentStatus = val;
        document.querySelectorAll('.status-pill').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.status === val);
        });
        filterProducts();
    }

    function showProductDetails(product) {
        const modal = document.getElementById('productModal');
        const content = document.getElementById('modalContent');
        const manufacturedDate = product.eliquid_manufactured_date || product.disposable_manufactured_date || '';
        const expiryDate = product.eliquid_expiry_date || product.disposable_expiry_date || '';
        const productColors = product.vapekit_color || product.device_color || '';

        const statusMap = {
            out_of_stock: '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-red-100 text-red-600 border border-red-200"><span class="material-symbols-outlined text-xs">cancel</span>Out of Stock</span>',
            low_stock: '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-amber-100 text-amber-700 border border-amber-200"><span class="material-symbols-outlined text-xs">warning</span>Low Stock</span>',
            in_stock: '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-emerald-100 text-emerald-700 border border-emerald-200"><span class="material-symbols-outlined text-xs">check_circle</span>In Stock</span>',
        };
        const statusBadge = statusMap[product.status] ?? statusMap['in_stock'];

        let specs = '';
        if (product.ml) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Volume</p>
                <p class="text-[#1a1a1a] font-extrabold text-xl">${escapeHtml(product.ml)}<span class="text-sm text-gray-400 font-normal ml-1">ml</span></p>
            </div>`;
        if (product.eliquid_flavor) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Flavor</p>
                <p class="text-[#1a1a1a] font-semibold">${escapeHtml(product.eliquid_flavor)}</p>
            </div>`;
        if (product.nicotine_strength) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Nicotine</p>
                <p class="text-[#1a1a1a] font-semibold">${escapeHtml(product.nicotine_strength)}</p>
            </div>`;
        if (product.puff_count) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Puff Count</p>
                <p class="text-[#1a1a1a] font-extrabold text-xl">${escapeHtml(product.puff_count)}<span class="text-sm text-gray-400 font-normal ml-1">puffs</span></p>
            </div>`;
        if (product.disposable_flavor) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 sm:col-span-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-2">Available Flavors</p>
                <div class="flex flex-wrap gap-1.5">
                    ${product.disposable_flavor.split(',').map(f =>
            `<span class="px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded-full">${escapeHtml(f.trim())}</span>`
        ).join('')}
                </div>
            </div>`;
        if (manufacturedDate) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Manufactured Date</p>
                <p class="text-[#1a1a1a] font-semibold">${formatDate(manufacturedDate)}</p>
            </div>`;
        if (expiryDate) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Expiry Date</p>
                <p class="text-[#1a1a1a] font-semibold">${formatDate(expiryDate)}</p>
            </div>`;
        if (productColors) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 sm:col-span-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-2">Color Options</p>
                <div class="flex flex-wrap gap-1.5">
                    ${String(productColors).split(',').filter(v => v.trim() !== '').map(color =>
            `<span class="px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-700 text-xs font-semibold rounded-full">${escapeHtml(color.trim())}</span>`
        ).join('')}
                </div>
            </div>`;
        if (product.unit_weight_grams) specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Unit Weight</p>
                <p class="text-[#1a1a1a] font-extrabold text-xl">${escapeHtml(Number(product.unit_weight_grams).toFixed(3))}<span class="text-sm text-gray-400 font-normal ml-1">g</span></p>
            </div>`;
        if (product.weight_tolerance_percent !== null && product.weight_tolerance_percent !== undefined && product.weight_tolerance_percent !== '') specs += `
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Weight Tolerance</p>
                <p class="text-[#1a1a1a] font-extrabold text-xl">${escapeHtml(Number(product.weight_tolerance_percent).toFixed(2))}<span class="text-sm text-gray-400 font-normal ml-1">%</span></p>
            </div>`;

        content.innerHTML = `
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <!-- Image column -->
                <div class="lg:col-span-2 flex flex-col gap-3">
                    ${product.item_image
                ? `<img src="<?= base_url('uploads/products/') ?>${product.item_image}" alt="${escapeHtml(product.item_name)}" class="w-full rounded-xl border border-gray-200 object-cover shadow-sm">`
                : `<div class="w-full aspect-square bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-8xl text-gray-300">inventory_2</span></div>`}

                    <div class="flex items-center gap-2 flex-wrap">
                        ${statusBadge}
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                            <span class="material-symbols-outlined text-xs">category</span>${escapeHtml(product.category_name)}
                        </span>
                    </div>

                    ${product.barcode ? `
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Barcode</p>
                            <p class="font-mono font-bold text-[#1a1a1a]">${escapeHtml(product.barcode)}</p>
                        </div>` : ''}
                </div>

                <!-- Details column -->
                <div class="lg:col-span-3 space-y-4">
                    <!-- Name / Brand -->
                    <div>
                        <h3 class="text-2xl font-extrabold text-[#1a1a1a] leading-tight">${escapeHtml(product.item_name)}</h3>
                        ${product.brand ? `<p class="text-gray-400 text-sm mt-0.5">${escapeHtml(product.brand)}</p>` : ''}
                    </div>

                    <!-- Price highlight -->
                    <div class="bg-emerald-500 rounded-xl p-5 text-white relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-white/10"></div>
                        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Selling Price</p>
                        <p class="text-4xl font-extrabold leading-none">₱${parseFloat(product.price).toFixed(2)}</p>
                    </div>

                    <!-- Stock & Cost -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Available Stock</p>
                            <p class="text-[#1a1a1a] font-extrabold text-2xl">${product.stock}<span class="text-sm text-gray-400 font-normal ml-1">units</span></p>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1">Cost Price</p>
                            <p class="text-[#1a1a1a] font-extrabold text-2xl">₱${parseFloat(product.cost ?? 0).toFixed(2)}</p>
                        </div>
                    </div>

                    <!-- Specs -->
                    ${specs ? `
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3">Specifications</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${specs}</div>
                        </div>` : ''}

                    <!-- Description -->
                    ${product.description ? `
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-2">Description</p>
                            <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">${escapeHtml(product.description)}</p>
                        </div>` : ''}
                </div>
            </div>`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('productModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function formatDate(value) {
        if (!value) return '-';
        const d = new Date(value);
        if (Number.isNaN(d.getTime())) return escapeHtml(value);
        return d.toLocaleDateString('en-PH', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    document.getElementById('productModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    function filterProducts() {
        const search = document.getElementById('productSearch').value.toLowerCase().trim();
        const catId = document.getElementById('categoryFilter').value;
        const cards = document.querySelectorAll('.product-card');
        let visible = 0;

        cards.forEach(card => {
            const matchSearch = !search || card.dataset.name.includes(search) || card.dataset.brand.includes(search);
            const matchCategory = !catId || card.dataset.category === catId;
            const matchStatus = !currentStatus || card.dataset.status === currentStatus;
            const show = matchSearch && matchCategory && matchStatus;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('productsGrid').style.display = visible > 0 ? '' : 'none';
        document.getElementById('noResults').style.display = visible > 0 ? 'none' : 'block';
        const countEl = document.getElementById('productCount');
        if (countEl) countEl.textContent = visible + ' product' + (visible !== 1 ? 's' : '');
    }

    let searchTimeout;
    document.getElementById('productSearch')?.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterProducts, 250);
    });
    document.getElementById('categoryFilter')?.addEventListener('change', filterProducts);
</script>
<?= $this->endSection() ?>