<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ───────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Products</h1>
        <p class="text-sm text-gray-400 mt-0.5">Manage your inventory at <span class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <a href="<?= base_url('admin/products/add') ?>"
       class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">add</span>
        Add New Item
    </a>
</div>

<!-- ── Filters & Search ───────────────────────────────────────────────── -->
<div class="bg-white border border-gray-100 rounded-xl shadow-sm p-4">
    <div class="flex flex-wrap items-center gap-3">
        <!-- Category Filter -->
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-400 text-lg">category</span>
            <select id="categoryFilter"
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                <option value="">All Categories</option>
                <?php if (isset($categories) && !empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['category_id'] ?>"><?= esc($category['category_name']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Status Filter -->
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-400 text-lg">filter_list</span>
            <select id="statusFilter"
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                <option value="">All Status</option>
                <option value="in_stock">In Stock</option>
                <option value="low_stock">Low Stock</option>
                <option value="out_of_stock">Out of Stock</option>
            </select>
        </div>

        <!-- Search -->
        <div class="flex items-center gap-2 flex-1 min-w-[180px]">
            <span class="material-symbols-outlined text-gray-400 text-lg">search</span>
            <input id="productSearch" type="text" placeholder="Search by name or barcode…"
                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
        </div>

        <div id="liveSyncBadge" class="ml-auto inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>
            Live Sync: Initializing...
        </div>
    </div>
</div>

<!-- ── Product Table (Desktop) ──────────────────────────────────────── -->
<div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden hidden lg:block">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">ID</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Item</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Category</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Stock</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Price</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Status</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Action</th>
                </tr>
            </thead>
            <tbody id="productsTableBody" class="divide-y divide-gray-50">
                <tr>
                    <td colspan="7" class="py-16 text-center text-gray-300">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm">Loading products…</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination (Desktop) -->
    <div id="productsPagination" class="flex items-center justify-between px-5 py-3.5 border-t border-gray-100 bg-gray-50/50">
        <span id="paginationInfo" class="text-xs text-gray-400"></span>
        <div class="flex items-center gap-1.5">
            <button id="prevPage"
                class="px-3 py-1.5 text-xs font-semibold border border-gray-200 text-gray-500 rounded-lg hover:border-emerald-500 hover:text-emerald-600 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                ← Prev
            </button>
            <span id="pageIndicator" class="text-xs font-bold text-[#1a1a1a] px-2"></span>
            <button id="nextPage"
                class="px-3 py-1.5 text-xs font-semibold border border-gray-200 text-gray-500 rounded-lg hover:border-emerald-500 hover:text-emerald-600 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                Next →
            </button>
        </div>
    </div>
</div>

<!-- ── Product Cards (Mobile) ─────────────────────────────────────── -->
<div class="lg:hidden">
    <div id="productsCardBody" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="col-span-full py-16 text-center text-gray-300">
            <div class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm">Loading products…</span>
            </div>
        </div>
    </div>

    <!-- Pagination (Mobile) -->
    <div id="productsPaginationMobile" class="flex flex-col items-center gap-2 px-4 py-3.5 mt-3 bg-white border border-gray-100 rounded-xl shadow-sm">
        <span id="paginationInfoMobile" class="text-xs text-gray-400"></span>
        <div class="flex items-center gap-1.5">
            <button id="prevPageMobile"
                class="px-3 py-1.5 text-xs font-semibold border border-gray-200 text-gray-500 rounded-lg hover:border-emerald-500 hover:text-emerald-600 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                ← Prev
            </button>
            <span id="pageIndicatorMobile" class="text-xs font-bold text-[#1a1a1a] px-2"></span>
            <button id="nextPageMobile"
                class="px-3 py-1.5 text-xs font-semibold border border-gray-200 text-gray-500 rounded-lg hover:border-emerald-500 hover:text-emerald-600 transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                Next →
            </button>
        </div>
    </div>
</div>

<!-- ── Update Price Modal ─────────────────────────────────────────────── -->
<div id="priceUpdateModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4">
    <div id="priceUpdateDialog" class="bg-white border border-gray-200 rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-[#1a1a1a]">Update Product Price</h3>
                <p id="priceModalProductName" class="text-xs text-gray-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closePriceUpdateModal()" class="p-2 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 transition-colors">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>

        <div class="p-5 space-y-5">
            <form id="updatePriceForm" class="space-y-4">
                <input type="hidden" id="priceModalProductId" name="product_id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-3">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Current Price</p>
                        <p id="priceModalCurrentPrice" class="text-lg font-extrabold text-[#1a1a1a] mt-1">₱0.00</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">New Price (₱) <span class="text-red-400">*</span></label>
                        <input type="number" id="priceModalNewPrice" name="new_price" min="0.01" step="0.01" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                            placeholder="0.00">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closePriceUpdateModal()"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-white border border-gray-200 text-gray-500 hover:border-red-300 hover:text-red-500 px-4 py-2.5 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="priceModalSubmitBtn"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors">
                        Update Price
                    </button>
                </div>
            </form>

            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-[#1a1a1a]">Price Activity Log</h4>
                    <button type="button" onclick="reloadPriceActivity()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 uppercase tracking-wide">Refresh</button>
                </div>
                <div id="priceActivityLog" class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                    <div class="px-4 py-4 text-sm text-gray-400">Select a product to load price activity.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let allProducts = [];
    let filteredProducts = [];
    let currentPage = 1;
    const itemsPerPage = 10;
    const liveRefreshMs = 3000;
    let liveRefreshTimer = null;
    let productsLoading = false;
    let activePriceProductId = null;

    const updatePriceUrl = '<?= base_url('admin/products/update-price') ?>';
    const priceActivityUrlBase = '<?= base_url('admin/products/price-activity/') ?>';

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => { clearTimeout(timeout); func(...args); };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function setLiveSyncBadge(ok, text) {
        const badge = document.getElementById('liveSyncBadge');
        if (!badge) return;

        const stamp = new Date().toLocaleTimeString('en-PH', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        if (ok) {
            badge.className = 'ml-auto inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100';
            badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>Live Sync: ${escapeHtml(text || ('Updated ' + stamp))}`;
            return;
        }

        badge.className = 'ml-auto inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-100';
        badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-amber-500 inline-block"></span>Live Sync: ${escapeHtml(text || 'Retrying...')}`;
    }

    async function loadProducts(options = {}) {
        const {
            silent = false,
            preservePage = false,
        } = options;

        if (productsLoading) return;
        productsLoading = true;

        const tbody = document.getElementById('productsTableBody');
        const cardBody = document.getElementById('productsCardBody');
        const spinnerHtml = `
            <div class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm">Loading products…</span>
            </div>`;

        if (!silent) {
            tbody.innerHTML = `<tr><td colspan="7" class="py-16 text-center text-gray-300">${spinnerHtml}</td></tr>`;
            cardBody.innerHTML = `<div class="col-span-full py-16 text-center text-gray-300">${spinnerHtml}</div>`;
        }

        try {
            const response = await fetch('<?= base_url('admin/products/get-products') ?>');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            const data = await response.json();
            if (data.success) {
                allProducts = data.products;
                filteredProducts = allProducts;
                filterProducts({ preservePage });
                setLiveSyncBadge(true, null);
            } else {
                throw new Error(data.message || 'Failed to load products');
            }
        } catch (error) {
            console.error('Error loading products:', error);
            if (silent) {
                setLiveSyncBadge(false, 'Connection issue, retrying...');
                return;
            }

            const errorHtml = `
                <div class="flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-4xl text-red-400">error</span>
                    <p class="text-sm font-semibold text-red-500">Failed to load products</p>
                    <p class="text-xs text-gray-400">${escapeHtml(error.message)}</p>
                    <button onclick="loadProducts({ silent: false, preservePage: true })" class="px-4 py-2 bg-emerald-500 text-white text-xs font-bold uppercase rounded-lg hover:bg-emerald-600 transition-all">Retry</button>
                </div>`;
            tbody.innerHTML = `<tr><td colspan="7" class="py-16 text-center">${errorHtml}</td></tr>`;
            cardBody.innerHTML = `<div class="col-span-full py-16 text-center">${errorHtml}</div>`;
            setLiveSyncBadge(false, 'Offline');
        } finally {
            productsLoading = false;
        }
    }

    function getStatusBadge(status) {
        if (status === 'out_of_stock') {
            return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-500"><span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>Out of Stock</span>';
        } else if (status === 'low_stock') {
            return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 inline-block"></span>Low Stock</span>';
        }
        return '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>In Stock</span>';
    }

    function displayProducts() {
        const tbody = document.getElementById('productsTableBody');
        const cardBody = document.getElementById('productsCardBody');

        if (filteredProducts.length === 0) {
            const emptyHtml = `
                <div class="flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-5xl text-gray-200">inventory_2</span>
                    <p class="text-sm font-semibold text-gray-400">No products found</p>
                    <p class="text-xs text-gray-300">Try adjusting your filters or search term</p>
                </div>`;
            tbody.innerHTML = `<tr><td colspan="7" class="py-20 text-center">${emptyHtml}</td></tr>`;
            cardBody.innerHTML = `<div class="col-span-full py-20 text-center">${emptyHtml}</div>`;
            updatePagination(0);
            return;
        }

        const start = (currentPage - 1) * itemsPerPage;
        const pageProducts = filteredProducts.slice(start, start + itemsPerPage);

        // Desktop table rows
        tbody.innerHTML = pageProducts.map(product => {
            const badge = getStatusBadge(product.status);
            const price = parseFloat(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            return `
            <tr class="hover:bg-gray-50/60 transition-colors group">
                <td class="px-5 py-3.5 font-mono text-xs font-bold text-gray-500">#${escapeHtml(product.product_id)}</td>
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        ${product.item_image
                            ? `<img src="<?= base_url('uploads/products/') ?>${escapeHtml(product.item_image)}" class="w-10 h-10 rounded-lg object-cover border border-gray-100 flex-shrink-0" alt="${escapeHtml(product.item_name)}">`
                            : '<div class="w-10 h-10 rounded-lg bg-gray-100 border border-gray-100 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-gray-300 text-base">image</span></div>'
                        }
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#1a1a1a] truncate">${escapeHtml(product.item_name)}</p>
                            <p class="text-[11px] text-gray-500 font-mono truncate">${escapeHtml(product.barcode) || '—'}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3.5">
                    <span class="text-xs font-semibold text-gray-700 bg-gray-200 px-2.5 py-1 rounded-full">${escapeHtml(product.category_name)}</span>
                </td>
                <td class="px-5 py-3.5 text-center text-sm font-bold text-[#1a1a1a]">${escapeHtml(product.stock)}</td>
                <td class="px-5 py-3.5 text-right text-sm font-bold text-[#1a1a1a]">₱${price}</td>
                <td class="px-5 py-3.5 text-center">${badge}</td>
                <td class="px-5 py-3.5 text-center">
                    <div class="inline-flex items-center gap-1.5">
                        <button onclick="viewProduct(${product.product_id})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-emerald-600 bg-emerald-50 hover:bg-emerald-500 hover:text-white rounded-lg transition-all"
                            title="View Product">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                        </button>
                        <button onclick="openPriceUpdateModal(${product.product_id})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-blue-600 bg-blue-50 hover:bg-blue-500 hover:text-white rounded-lg transition-all"
                            title="Update Price">
                            <span class="material-symbols-outlined text-sm">sell</span>
                        </button>
                        <button onclick="printBarcode('${escapeHtml(product.barcode)}', ${parseFloat(product.price).toFixed(2)}, ${parseInt(product.stock) || 1})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-gray-600 bg-gray-100 hover:bg-[#1a1a1a] hover:text-white rounded-lg transition-all"
                            ${!product.barcode ? 'disabled title="No barcode" style="opacity:0.4;cursor:not-allowed"' : 'title="Print Barcode"'}>
                            <span class="material-symbols-outlined text-sm">print</span>
                        </button>
                    </div>
                </td>
            </tr>`;
        }).join('');

        // Mobile cards
        cardBody.innerHTML = pageProducts.map(product => {
            const badge = getStatusBadge(product.status);
            const price = parseFloat(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            return `
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="p-4">
                    <div class="flex items-start gap-3">
                        ${product.item_image
                            ? `<img src="<?= base_url('uploads/products/') ?>${escapeHtml(product.item_image)}" class="w-14 h-14 rounded-lg object-cover border border-gray-100 flex-shrink-0" alt="${escapeHtml(product.item_name)}">`
                            : '<div class="w-14 h-14 rounded-lg bg-gray-100 border border-gray-100 flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-gray-300 text-xl">image</span></div>'
                        }
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-bold text-[#1a1a1a] leading-tight">${escapeHtml(product.item_name)}</p>
                                ${badge}
                            </div>
                            <p class="text-[11px] text-gray-400 font-mono mt-0.5">${escapeHtml(product.barcode) || '—'}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs font-semibold text-gray-700 bg-gray-200 px-2 py-0.5 rounded-full">${escapeHtml(product.category_name)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 mt-3 pt-3 border-t border-gray-100">
                        <div class="text-center">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Price</p>
                            <p class="text-sm font-extrabold text-emerald-600 mt-0.5">₱${price}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Stock</p>
                            <p class="text-sm font-extrabold text-[#1a1a1a] mt-0.5">${escapeHtml(product.stock)}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">ID</p>
                            <p class="text-sm font-bold text-gray-500 font-mono mt-0.5">#${escapeHtml(product.product_id)}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mt-3">
                        <button onclick="viewProduct(${product.product_id})"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-[11px] font-bold uppercase tracking-wide text-emerald-600 bg-emerald-50 hover:bg-emerald-500 hover:text-white rounded-lg transition-all"
                            title="View Product">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                        </button>
                        <button onclick="openPriceUpdateModal(${product.product_id})"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-[11px] font-bold uppercase tracking-wide text-blue-600 bg-blue-50 hover:bg-blue-500 hover:text-white rounded-lg transition-all"
                            title="Update Price">
                            <span class="material-symbols-outlined text-sm">sell</span>
                        </button>
                        <button onclick="printBarcode('${escapeHtml(product.barcode)}', ${parseFloat(product.price).toFixed(2)}, ${parseInt(product.stock) || 1})"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-[11px] font-bold uppercase tracking-wide text-gray-600 bg-gray-100 hover:bg-[#1a1a1a] hover:text-white rounded-lg transition-all"
                            ${!product.barcode ? 'disabled title="No barcode" style="opacity:0.4;cursor:not-allowed"' : 'title="Print Barcode"'}>
                            <span class="material-symbols-outlined text-sm">print</span>
                        </button>
                    </div>
                </div>
            </div>`;
        }).join('');

        updatePagination(filteredProducts.length);
    }

    function updatePagination(totalItems) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        const start = totalItems ? (currentPage - 1) * itemsPerPage + 1 : 0;
        const end = Math.min(currentPage * itemsPerPage, totalItems);

        const infoText = totalItems ? `Showing ${start}–${end} of ${totalItems} products` : 'No products';
        const pageText = totalPages ? `Page ${currentPage} of ${totalPages}` : '';
        const isPrevDisabled = currentPage === 1 || totalItems === 0;
        const isNextDisabled = currentPage >= totalPages || totalItems === 0;

        // Desktop
        document.getElementById('paginationInfo').textContent = infoText;
        document.getElementById('pageIndicator').textContent = pageText;
        document.getElementById('prevPage').disabled = isPrevDisabled;
        document.getElementById('nextPage').disabled = isNextDisabled;

        // Mobile
        document.getElementById('paginationInfoMobile').textContent = infoText;
        document.getElementById('pageIndicatorMobile').textContent = pageText;
        document.getElementById('prevPageMobile').disabled = isPrevDisabled;
        document.getElementById('nextPageMobile').disabled = isNextDisabled;
    }

    function filterProducts(options = {}) {
        const { preservePage = false } = options;
        const searchTerm = document.getElementById('productSearch').value.toLowerCase().trim();
        const categoryId = document.getElementById('categoryFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;

        filteredProducts = allProducts.filter(product => {
            const matchesSearch = !searchTerm ||
                product.product_id.toString().includes(searchTerm) ||
                product.item_name.toLowerCase().includes(searchTerm) ||
                (product.barcode && product.barcode.toLowerCase().includes(searchTerm)) ||
                (product.brand && product.brand.toLowerCase().includes(searchTerm));
            const matchesCategory = !categoryId || product.category_id.toString() === categoryId;
            const matchesStatus = !statusFilter || product.status === statusFilter;
            return matchesSearch && matchesCategory && matchesStatus;
        });

        if (!preservePage) {
            currentPage = 1;
        }

        const totalPages = Math.max(1, Math.ceil(filteredProducts.length / itemsPerPage));
        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        displayProducts();
    }

    const debouncedFilter = debounce(filterProducts, 300);

    document.getElementById('productSearch')?.addEventListener('input', debouncedFilter);
    document.getElementById('categoryFilter')?.addEventListener('change', filterProducts);
    document.getElementById('statusFilter')?.addEventListener('change', filterProducts);

    function goPage(delta, scrollTarget) {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        const next = currentPage + delta;
        if (next < 1 || next > totalPages) return;
        currentPage = next;
        displayProducts();
        scrollTarget?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    ['prevPage', 'prevPageMobile'].forEach(id =>
        document.getElementById(id)?.addEventListener('click', () =>
            goPage(-1, document.getElementById(id === 'prevPageMobile' ? 'productsCardBody' : null) ?? document.querySelector('.overflow-x-auto'))
        )
    );
    ['nextPage', 'nextPageMobile'].forEach(id =>
        document.getElementById(id)?.addEventListener('click', () =>
            goPage(1, document.getElementById(id === 'nextPageMobile' ? 'productsCardBody' : null) ?? document.querySelector('.overflow-x-auto'))
        )
    );

    function formatMoney(value) {
        return `₱${Number(value || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    function closePriceUpdateModal() {
        const modal = document.getElementById('priceUpdateModal');
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
        activePriceProductId = null;
    }

    async function loadPriceActivity(productId) {
        const logContainer = document.getElementById('priceActivityLog');
        if (!logContainer) return;

        logContainer.innerHTML = '<div class="px-4 py-4 text-sm text-gray-400">Loading activity...</div>';

        try {
            const response = await fetch(`${priceActivityUrlBase}${productId}`);
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to load price activity.');
            }

            const logs = Array.isArray(data.logs) ? data.logs : [];
            if (logs.length === 0) {
                logContainer.innerHTML = '<div class="px-4 py-4 text-sm text-gray-400">No price activity found for this product.</div>';
                return;
            }

            logContainer.innerHTML = logs.map(log => {
                const oldPrice = formatMoney(log.old_price);
                const newPrice = formatMoney(log.new_price);
                const actor = escapeHtml(log.actor || 'Unknown');
                const when = log.created_at ? new Date(log.created_at.replace(' ', 'T')).toLocaleString('en-PH') : 'Unknown time';

                return `
                    <div class="px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#1a1a1a]">${oldPrice} <span class="text-gray-400">→</span> ${newPrice}</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">by ${actor}</p>
                            </div>
                            <p class="text-[10px] text-gray-400 whitespace-nowrap">${escapeHtml(when)}</p>
                        </div>
                    </div>`;
            }).join('');
        } catch (error) {
            logContainer.innerHTML = `<div class="px-4 py-4 text-sm text-red-500">${escapeHtml(error.message || 'Failed to load logs.')}</div>`;
        }
    }

    function reloadPriceActivity() {
        if (!activePriceProductId) return;
        loadPriceActivity(activePriceProductId);
    }

    function openPriceUpdateModal(productId) {
        const modal = document.getElementById('priceUpdateModal');
        const product = allProducts.find(p => Number(p.product_id) === Number(productId));
        if (!modal || !product) return;

        activePriceProductId = Number(productId);

        document.getElementById('priceModalProductId').value = String(product.product_id);
        document.getElementById('priceModalProductName').textContent = `${product.item_name} (#${product.product_id})`;
        document.getElementById('priceModalCurrentPrice').textContent = formatMoney(product.price);
        document.getElementById('priceModalNewPrice').value = Number(product.price || 0).toFixed(2);

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        loadPriceActivity(activePriceProductId);
        setTimeout(() => document.getElementById('priceModalNewPrice')?.focus(), 30);
    }

    document.getElementById('priceUpdateModal')?.addEventListener('click', function(e) {
        if (e.target?.id === 'priceUpdateModal') {
            closePriceUpdateModal();
        }
    });

    document.getElementById('updatePriceForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const productId = Number(document.getElementById('priceModalProductId')?.value || 0);
        const newPriceValue = document.getElementById('priceModalNewPrice')?.value || '';
        const submitBtn = document.getElementById('priceModalSubmitBtn');

        if (!productId) {
            Swal.fire({ icon: 'error', title: 'Invalid Product', text: 'Missing product reference.' });
            return;
        }

        if (!newPriceValue || Number(newPriceValue) <= 0) {
            Swal.fire({ icon: 'error', title: 'Invalid Price', text: 'Please provide a valid price greater than 0.' });
            return;
        }

        const fd = new FormData();
        fd.append('product_id', String(productId));
        fd.append('new_price', String(newPriceValue));
        fd.append('notes', '');

        const originalLabel = submitBtn?.innerHTML;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Updating...';
        }

        try {
            const response = await fetch(updatePriceUrl, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: fd
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to update product price.');
            }

            const idx = allProducts.findIndex(p => Number(p.product_id) === Number(productId));
            if (idx !== -1) {
                allProducts[idx].price = Number(data.new_price).toFixed(2);
            }

            document.getElementById('priceModalCurrentPrice').textContent = formatMoney(data.new_price);
            document.getElementById('priceModalNewPrice').value = Number(data.new_price).toFixed(2);

            filterProducts({ preservePage: true });
            await loadPriceActivity(productId);

            Swal.fire({
                icon: 'success',
                title: 'Price Updated Successfully',
                text: `New price: ${formatMoney(data.new_price)}`,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#10b981',
                color: '#ffffff',
                iconColor: '#ffffff',
                target: '#priceUpdateModal'
            });
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Update Failed',
                text: error.message || 'Failed to update product price.'
            });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalLabel || 'Update Price';
            }
        }
    });

    function viewProduct(id) {
        window.location.href = `<?= base_url('admin/products/view/') ?>${id}`;
    }

    function printBarcode(barcode, price, stockQty) {
        if (!barcode) return;
        const numCopies = stockQty || 1;

        // Create a temporary SVG to render the barcode
        const tempSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        document.body.appendChild(tempSvg);
        JsBarcode(tempSvg, barcode, { format: 'CODE128', width: 2.5, height: 60, displayValue: true, fontSize: 14, margin: 5 });
        const svgHtml = tempSvg.outerHTML;
        document.body.removeChild(tempSvg);

        const labelHtml = `
            ${svgHtml}
            <p class="price">₱${parseFloat(price).toFixed(2)}</p>
            <p class="store">Bisdak Vape Shop</p>
        `;

        const printWindow = window.open('', '', 'height=600,width=1200');
        printWindow.document.write('<html><head><title>Print Product Labels</title>');
        printWindow.document.write('<style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:Arial,sans-serif;padding:0.5in;}.lc{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}.l{border:2px solid #000;padding:20px;text-align:center;page-break-inside:avoid;}.l svg{margin-bottom:12px;max-width:100%;}.price{font-size:26px;font-weight:bold;}.store{font-weight:bold;font-size:12px;color:#555;margin-top:6px;}@page{size:A4 portrait;margin:0.5in;}</style></head><body><div class="lc">');
        for (let i = 0; i < numCopies; i++) printWindow.document.write(`<div class="l">${labelHtml}</div>`);
        printWindow.document.write('</div></body></html>');
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => { printWindow.print(); printWindow.close(); }, 250);
    }

    function startLiveRefresh() {
        if (liveRefreshTimer) {
            clearInterval(liveRefreshTimer);
        }

        liveRefreshTimer = setInterval(() => {
            if (document.hidden) return;
            loadProducts({ silent: true, preservePage: true });
        }, liveRefreshMs);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const searchParam = params.get('search');
        if (searchParam) document.getElementById('productSearch').value = searchParam;
        loadProducts({ silent: false, preservePage: false });
        startLiveRefresh();
    });

    window.addEventListener('beforeunload', () => {
        if (liveRefreshTimer) {
            clearInterval(liveRefreshTimer);
            liveRefreshTimer = null;
        }
    });
</script>
<?= $this->endSection() ?>