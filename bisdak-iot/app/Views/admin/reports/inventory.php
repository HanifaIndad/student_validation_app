<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ───────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Inventory Report</h1>
        <p class="text-sm text-gray-500 mt-0.5">Stock levels, valuation & restock history at <span class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <span class="material-symbols-outlined text-sm">calendar_today</span>
        <?= date('F d, Y') ?>
    </div>
</div>

<!-- ── Summary Cards ─────────────────────────────────────────────────── -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-3 col-span-2 lg:col-span-1">
        <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-white text-xl">inventory_2</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Total Products</p>
            <p class="text-2xl font-extrabold text-white"><?= number_format($totalProducts) ?></p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-emerald-500 text-xl">check_circle</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">In Stock</p>
            <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= number_format($inStock) ?></p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-amber-500 text-xl">warning</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Low Stock</p>
            <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= number_format($lowStock) ?></p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-red-500 text-xl">error</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Out of Stock</p>
            <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= number_format($outOfStock) ?></p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex items-center gap-3">
        <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-blue-500 text-xl">payments</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Stock Value</p>
            <p class="text-xl font-extrabold text-[#1a1a1a]">₱<?= number_format($totalStockValue, 0) ?></p>
        </div>
    </div>
</div>

<!-- ── Two-column grid ───────────────────────────────────────────────── -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

    <!-- Stock by Category -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
            <span class="material-symbols-outlined text-emerald-500 text-lg">category</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Stock by Category</h3>
        </div>
        <?php if (empty($byCategory)): ?>
        <div class="py-12 text-center text-gray-400">
            <span class="material-symbols-outlined text-4xl">inbox</span>
            <p class="text-sm mt-2">No data available</p>
        </div>
        <?php else: ?>
        <div class="divide-y divide-gray-50">
            <?php
            $maxStock = max(array_column($byCategory, 'total_stock')) ?: 1;
            foreach ($byCategory as $cat):
                $pct = round(($cat['total_stock'] / $maxStock) * 100);
            ?>
            <div class="px-5 py-3.5">
                <div class="flex justify-between items-center mb-1.5">
                    <span class="text-xs font-semibold text-[#1a1a1a]"><?= esc($cat['category_name']) ?></span>
                    <span class="text-[10px] font-bold text-gray-400"><?= number_format($cat['total_stock']) ?> units · <?= $cat['total_items'] ?> items</span>
                </div>
                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full" style="width:<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Recent Restock Logs -->
    <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
            <span class="material-symbols-outlined text-emerald-500 text-lg">history</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Recent Restock Activity</h3>
        </div>
        <?php if (empty($restockLogs)): ?>
        <div class="py-12 text-center text-gray-400">
            <span class="material-symbols-outlined text-4xl">inventory</span>
            <p class="text-sm mt-2">No restock activity yet</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Product</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-center">Added</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">By</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($restockLogs as $log): ?>
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3 text-sm font-semibold text-[#1a1a1a]"><?= esc($log['item_name'] ?? '—') ?></td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-block text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">+<?= $log['quantity'] ?></span>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-600"><?= esc($log['staff_name'] ?? '—') ?></td>
                        <td class="px-5 py-3 text-xs text-gray-400"><?= date('M d, Y g:i A', strtotime($log['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ── Full Product Table ────────────────────────────────────────────── -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 border-b border-gray-100">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-500 text-lg">table_view</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">All Products</h3>
        </div>
        <input type="text" id="productSearch" placeholder="Search product..." onkeyup="filterTable()"
            class="text-xs border border-gray-200 rounded-lg px-3 py-2 w-full sm:w-56 focus:outline-none focus:ring-2 focus:ring-emerald-300">
    </div>
    <?php if (empty($products)): ?>
    <div class="py-16 text-center text-gray-400">
        <span class="material-symbols-outlined text-5xl">inventory_2</span>
        <p class="text-sm mt-3">No products found</p>
    </div>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="w-full text-left" id="productTable">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Product</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Category</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-center">Stock</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-center">Alert At</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-right">Cost</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-right">Price</th>
                    <th class="px-5 py-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($products as $p):
                    $statusMap = [
                        'in_stock'    => ['bg-emerald-100 text-emerald-700', 'In Stock'],
                        'low_stock'   => ['bg-amber-100 text-amber-700', 'Low Stock'],
                        'out_of_stock'=> ['bg-red-100 text-red-700', 'Out of Stock'],
                    ];
                    [$sc, $sl] = $statusMap[$p['status']] ?? ['bg-gray-100 text-gray-500', $p['status']];
                ?>
                <tr class="hover:bg-gray-50/60 transition-colors">
                    <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($p['item_name']) ?></td>
                    <td class="px-5 py-3.5 text-xs text-gray-500"><?= esc($p['category_name'] ?? '—') ?></td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="text-sm font-bold <?= $p['stock'] == 0 ? 'text-red-500' : ($p['stock'] <= $p['low_stock_alert'] ? 'text-amber-500' : 'text-emerald-600') ?>">
                            <?= number_format($p['stock']) ?>
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-center text-xs text-gray-400"><?= $p['low_stock_alert'] ?? '—' ?></td>
                    <td class="px-5 py-3.5 text-right text-xs text-gray-500">₱<?= number_format($p['cost'], 2) ?></td>
                    <td class="px-5 py-3.5 text-right text-xs font-semibold text-[#1a1a1a]">₱<?= number_format($p['price'], 2) ?></td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="inline-block text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?= $sc ?>"><?= $sl ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function filterTable() {
        const q = document.getElementById('productSearch').value.toLowerCase();
        document.querySelectorAll('#productTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    }
</script>
<?= $this->endSection() ?>
