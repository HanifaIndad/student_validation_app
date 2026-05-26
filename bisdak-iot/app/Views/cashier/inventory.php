<?= $this->extend('layouts/app_main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/cashier-inventory.css') ?>">
<style>
    .inventory-hero-panel {
        position: relative;
        overflow: hidden;
        border: 1px solid #d1fae5;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 48%, #ffffff 100%);
    }

    .inventory-hero-panel::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.18), rgba(16, 185, 129, 0));
        top: -180px;
        right: -120px;
        pointer-events: none;
    }

    .inventory-hero-panel::after {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(5, 150, 105, 0.14), rgba(5, 150, 105, 0));
        bottom: -170px;
        left: -100px;
        pointer-events: none;
    }

    .inventory-hero-content {
        position: relative;
        z-index: 1;
    }

    .inventory-stat-chip {
        border: 1px solid rgba(209, 250, 229, 0.9);
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(4px);
    }

    .inventory-details-shell {
        border: 1px solid #d1d5db;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    .inventory-details-aside {
        background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="cashier-inventory-page space-y-4 lg:space-y-6 pb-2">

    <?php // ── Hero + stat deck ──────────────────────────────────── ?>
    <div class="inventory-hero-panel rounded-3xl p-4 sm:p-5 lg:p-6 shadow-sm">
        <div class="inventory-hero-content space-y-4 lg:space-y-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.18em] text-emerald-600 font-semibold">Smart Inventory Desk</p>
                    <h1 class="text-3xl lg:text-4xl font-black text-[#064e3b] tracking-tight">Inventory Control Center</h1>
                    <p class="text-emerald-800/80 text-sm mt-1">Track stock health, first-to-sell serial flow, and restock readiness in one view.</p>
                </div>
                <div class="self-start sm:self-center text-emerald-800 text-xs font-mono bg-white/90 border border-emerald-100 px-3 py-1.5 rounded-lg shadow-sm whitespace-nowrap">
                    <?= date('D, d M Y') ?>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <?php
                $cards = [
                    ['label' => 'Total Products',  'value' => $summary['total'],        'icon' => 'inventory_2', 'iconColor' => 'text-slate-600',   'iconBg' => 'bg-slate-100'],
                    ['label' => 'In Stock',        'value' => $summary['in_stock'],     'icon' => 'check_circle','iconColor' => 'text-emerald-600', 'iconBg' => 'bg-emerald-100'],
                    ['label' => 'Low Stock',       'value' => $summary['low_stock'],    'icon' => 'warning',     'iconColor' => 'text-amber-600',   'iconBg' => 'bg-amber-100'],
                    ['label' => 'Out of Stock',    'value' => $summary['out_of_stock'], 'icon' => 'cancel',      'iconColor' => 'text-rose-600',    'iconBg' => 'bg-rose-100'],
                ];
                foreach ($cards as $card): ?>
                    <div class="inventory-stat-chip rounded-2xl p-4 flex items-center gap-3 min-w-0 h-full shadow-sm">
                        <div class="flex-shrink-0 rounded-xl p-2.5 <?= $card['iconBg'] ?>">
                            <span class="material-symbols-outlined <?= $card['iconColor'] ?> text-2xl leading-none block"><?= $card['icon'] ?></span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-gray-500 text-xs font-medium truncate"><?= $card['label'] ?></p>
                            <p class="text-[#0f172a] text-2xl font-black leading-tight tabular-nums"><?= $card['value'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php // ── Main inventory list shell ─────────────────────────── ?>
    <div class="bg-white border border-emerald-100 rounded-2xl overflow-hidden shadow-sm">

        <?php // ── Toolbar ────────────────────────────────────────── ?>
        <div class="px-4 sm:px-5 py-4 border-b border-emerald-100 bg-gradient-to-r from-white to-emerald-50/40">
            <div class="inventory-toolbar flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                <?php // Left: title ?>
                <div class="flex items-center gap-2.5 flex-shrink-0">
                    <span class="material-symbols-outlined text-emerald-600 text-2xl leading-none">deployed_code_history</span>
                    <div>
                        <p class="text-sm font-semibold text-[#0f172a] leading-tight">Product Inventory</p>
                        <p class="text-[11px] text-gray-500 mt-0.5"><?= count($products) ?> item<?= count($products) === 1 ? '' : 's' ?> in current view</p>
                    </div>
                </div>

                <?php // Right: filters + search ?>
                <div class="inventory-toolbar-controls flex flex-col sm:flex-row sm:items-center gap-2 flex-wrap">

                    <?php // Status filter pills ?>
                    <div class="inventory-filter-group flex items-center gap-2 flex-wrap">
                        <span class="text-gray-500 text-xs font-semibold whitespace-nowrap uppercase tracking-widest">Status</span>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <a href="<?= site_url('cashier/inventory' . ($search !== '' ? '?search=' . urlencode($search) : '')) ?>"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition-all <?= $statusFilter === '' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-white text-gray-500 border border-gray-200 hover:bg-emerald-50 hover:text-emerald-700' ?>">
                                All
                            </a>
                            <a href="<?= site_url('cashier/inventory?status=in_stock' . ($search !== '' ? '&search=' . urlencode($search) : '')) ?>"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all <?= $statusFilter === 'in_stock' ? 'bg-emerald-500 text-white shadow-sm' : 'bg-white text-gray-500 border border-gray-200 hover:bg-emerald-50 hover:text-emerald-700' ?>">
                                <span class="material-symbols-outlined text-[14px] leading-none">check_circle</span>
                                In Stock
                            </a>
                            <a href="<?= site_url('cashier/inventory?status=low_stock' . ($search !== '' ? '&search=' . urlencode($search) : '')) ?>"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all <?= $statusFilter === 'low_stock' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-gray-500 border border-gray-200 hover:bg-amber-50 hover:text-amber-700' ?>">
                                <span class="material-symbols-outlined text-[14px] leading-none">warning</span>
                                Low Stock
                            </a>
                            <a href="<?= site_url('cashier/inventory?status=out_of_stock' . ($search !== '' ? '&search=' . urlencode($search) : '')) ?>"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all <?= $statusFilter === 'out_of_stock' ? 'bg-red-500 text-white shadow-sm' : 'bg-white text-gray-500 border border-gray-200 hover:bg-red-50 hover:text-red-700' ?>">
                                <span class="material-symbols-outlined text-[14px] leading-none">cancel</span>
                                Out of Stock
                            </a>
                        </div>
                    </div>

                    <?php // Search + clear ?>
                    <div class="inventory-search-group flex items-center gap-2">
                        <div class="relative flex-1 sm:flex-none inventory-search-input-wrap">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[18px] leading-none pointer-events-none">search</span>
                            <input id="searchInput" type="text" placeholder="Name or brand…"
                                   value="<?= esc($search) ?>"
                                   class="bg-white border border-emerald-100 text-[#1a1a1a] pl-9 pr-4 py-2 rounded-xl
                                          focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30
                                          text-sm w-full sm:w-56 transition-all placeholder-gray-400 shadow-sm" />
                        </div>
                        <?php if ($search !== ''): ?>
                            <a href="<?= site_url('cashier/inventory' . ($statusFilter !== '' ? '?status=' . urlencode($statusFilter) : '')) ?>"
                               class="flex-shrink-0 inline-flex items-center text-gray-500 hover:text-[#0f172a] text-sm bg-white hover:bg-emerald-50 border border-emerald-100 px-3 py-2 rounded-xl transition-all shadow-sm">
                                Clear
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <?php // ── Mobile card list (< md) ───────────────────────── ?>
        <div class="md:hidden p-3 space-y-3">
            <?php if (empty($products)): ?>
                <div class="px-4 py-12 text-center rounded-2xl border border-emerald-100 bg-white">
                    <div class="flex flex-col items-center gap-3">
                        <span class="material-symbols-outlined text-5xl text-gray-300">inventory_2</span>
                        <span class="text-sm text-gray-400">
                            <?= ($search !== '' || $statusFilter !== '') ? 'No products matched your filters' : 'No products found.' ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $i => $product):
                    $statusMeta = match ($product['live_status']) {
                        'out_of_stock' => ['label' => 'Out of Stock', 'class' => 'bg-red-50 text-red-500'],
                        'low_stock'    => ['label' => 'Low Stock',    'class' => 'bg-amber-50 text-amber-600'],
                        default        => ['label' => 'In Stock',     'class' => 'bg-emerald-50 text-emerald-600'],
                    };
                    if (!empty($product['has_expired_stock'])) {
                        $statusMeta = ['label' => 'Expired Stock', 'class' => 'bg-rose-50 text-rose-600'];
                    }
                    $alertLevel = (int) ($product['low_stock_alert'] ?? 0);
                    $stock      = (int) $product['stock'];
                    $previousStock = isset($product['previous_stock']) ? (int) $product['previous_stock'] : null;
                    $firstToSellSerials = array_values(array_filter((array) ($product['first_to_sell_serials'] ?? []), static fn($serial) => trim((string) $serial) !== ''));
                    $firstToSellSerialLabel = !empty($firstToSellSerials)
                        ? implode(', ', array_slice($firstToSellSerials, 0, 3))
                        : 'No in-stock serial yet';
                    $expiredQty = (int) ($product['expired_qty'] ?? 0);
                    $expiredDate = $product['earliest_expired_date'] ?? null;
                ?>
                    <div class="rounded-2xl border border-emerald-100 bg-white/95 px-4 py-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-400 mb-0.5">#<?= $i + 1 ?></p>
                                <button type="button" onclick="selectInventoryProduct(<?= (int) $product['product_id'] ?>)"
                                        class="font-semibold text-[#1a1a1a] text-sm text-left break-words hover:text-emerald-600 transition-colors leading-tight">
                                    <?= esc($product['item_name']) ?>
                                </button>
                                <?php if (!empty($product['brand'])): ?>
                                    <p class="text-gray-400 text-xs mt-0.5 break-words"><?= esc($product['brand']) ?></p>
                                <?php endif; ?>
                            </div>
                            <span class="flex-shrink-0 <?= $statusMeta['class'] ?> px-2.5 py-1 rounded-full text-[11px] font-semibold whitespace-nowrap">
                                <?= $statusMeta['label'] ?>
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                            <div>
                                <p class="text-gray-400">Category</p>
                                <p class="text-[#1a1a1a] font-medium break-words mt-0.5"><?= esc($product['category_name'] ?? '—') ?></p>
                            </div>
                            <div>
                                <p class="text-gray-400">Alert</p>
                                <p class="text-[#1a1a1a] font-semibold tabular-nums mt-0.5"><?= $alertLevel > 0 ? $alertLevel : '—' ?></p>
                            </div>
                            <div>
                                <p class="text-gray-400">Stock</p>
                                <p class="text-[#1a1a1a] font-semibold tabular-nums mt-0.5"><?= number_format($stock) ?></p>
                            </div>
                            <div>
                                <p class="text-gray-400">Previous Stock</p>
                                <p class="text-[#1a1a1a] font-semibold tabular-nums mt-0.5"><?= $previousStock !== null ? number_format($previousStock) : '—' ?></p>
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2 text-[11px]">
                            <div class="rounded-lg border border-red-100 bg-red-50 px-3 py-2">
                                <p class="text-red-500 font-medium">Stock Out</p>
                                <p class="text-red-600 font-semibold tabular-nums mt-0.5"><?= number_format((int) ($product['qty_taken'] ?? 0)) ?></p>
                            </div>
                            <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2">
                                <p class="text-emerald-600 font-medium">Stock In</p>
                                <p class="text-emerald-700 font-semibold tabular-nums mt-0.5">+<?= number_format((int) ($product['qty_added'] ?? 0)) ?></p>
                            </div>
                        </div>

                        <div class="mt-2 rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2 text-[11px]">
                            <p class="text-indigo-600 font-medium">First To Sell Product</p>
                            <p class="text-indigo-700 font-semibold mt-0.5">
                                <?= esc($firstToSellSerialLabel) ?>
                            </p>
                        </div>

                        <?php if ($expiredQty > 0): ?>
                            <div class="mt-2 rounded-lg border border-rose-100 bg-rose-50 px-3 py-2 text-[11px]">
                                <p class="text-rose-600 font-medium">Expired Stock</p>
                                <p class="text-rose-700 font-semibold mt-0.5">
                                    <?= number_format($expiredQty) ?> pcs<?= !empty($expiredDate) ? ' • since ' . esc(date('M d, Y', strtotime((string) $expiredDate))) : '' ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <button type="button" onclick="selectInventoryProduct(<?= (int) $product['product_id'] ?>)"
                                    class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 px-3 py-2 rounded-lg text-xs font-medium transition-all shadow-sm">
                                <span class="material-symbols-outlined text-[15px] leading-none">info</span>
                                Details
                            </button>
                            <button type="button"
                                            data-id="<?= esc($product['product_id']) ?>"
                                            data-name="<?= esc($product['item_name']) ?>"
                                            data-stock="<?= (int) $product['stock'] ?>"
                                            data-has-expiry="<?= !empty($product['has_expiry_date']) ? '1' : '0' ?>"
                                            onclick="openRestockModal(this)"
                                            class="inline-flex items-center justify-center gap-1.5 bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all shadow-sm">
                                <span class="material-symbols-outlined text-[15px] leading-none">add_circle</span>
                                Restock
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php // ── Desktop table (≥ md) ──────────────────────────── ?>
        <div class="hidden md:block overflow-x-auto px-2 pb-2">
            <table class="w-full table-fixed text-xs lg:text-sm text-gray-600 border-separate border-spacing-y-2">
                <thead>
                    <tr>
                        <th class="w-10 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">#</th>
                        <th class="w-[17%] px-3 lg:pl-3.5 lg:pr-2.5 xl:pl-4 xl:pr-3 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Product</th>
                        <th class="w-[11%] px-2 lg:pl-2.5 lg:pr-3 xl:pl-3 xl:pr-3.5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Category</th>
                        <th class="w-24 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Previous</th>
                        <th class="w-20 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Stock</th>
                        <th class="hidden xl:table-cell w-24 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Stock Out</th>
                        <th class="hidden xl:table-cell w-24 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Stock In</th>
                        <th class="w-28 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Status</th>
                        <th class="w-36 xl:w-40 px-3 lg:px-4 xl:px-5 pb-1 text-left font-semibold text-gray-400 text-[11px] uppercase tracking-widest">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center border border-emerald-100 rounded-2xl bg-white">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="material-symbols-outlined text-5xl text-gray-300">inventory_2</span>
                                    <span class="text-sm text-gray-400">
                                        <?= ($search !== '' || $statusFilter !== '') ? 'No products matched your filters' : 'No products found.' ?>
                                    </span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $i => $product):
                            $statusMeta = match ($product['live_status']) {
                                'out_of_stock' => ['label' => 'Out of Stock', 'class' => 'bg-red-50 text-red-500'],
                                'low_stock'    => ['label' => 'Low Stock',    'class' => 'bg-amber-50 text-amber-600'],
                                default        => ['label' => 'In Stock',     'class' => 'bg-emerald-50 text-emerald-600'],
                            };
                            if (!empty($product['has_expired_stock'])) {
                                $statusMeta = ['label' => 'Expired Stock', 'class' => 'bg-rose-50 text-rose-600'];
                            }
                            $alertLevel = (int) ($product['low_stock_alert'] ?? 0);
                            $stock      = (int) $product['stock'];
                            $previousStock = isset($product['previous_stock']) ? (int) $product['previous_stock'] : null;
                            $firstToSellSerials = array_values(array_filter((array) ($product['first_to_sell_serials'] ?? []), static fn($serial) => trim((string) $serial) !== ''));
                            $expiredQty = (int) ($product['expired_qty'] ?? 0);
                        ?>
                            <tr class="border border-emerald-100 rounded-2xl bg-white hover:bg-emerald-50/40 transition-colors shadow-sm">

                                <td class="px-3 lg:px-4 xl:px-5 py-3.5 text-gray-400 font-mono text-xs align-middle"><?= $i + 1 ?></td>

                                <td class="px-3 lg:pl-3.5 lg:pr-2.5 xl:pl-4 xl:pr-3 py-3.5 align-middle">
                                    <button type="button" onclick="selectInventoryProduct(<?= (int) $product['product_id'] ?>)"
                                            class="font-medium text-[#1a1a1a] leading-tight hover:text-emerald-600 transition-colors text-left break-words block">
                                        <?= esc($product['item_name']) ?>
                                    </button>
                                    <?php if (!empty($product['brand'])): ?>
                                        <p class="text-gray-400 text-xs mt-0.5 break-words"><?= esc($product['brand']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($firstToSellSerials)): ?>
                                        <p class="text-[11px] text-indigo-600 mt-1">
                                            First to sell product: <?= esc(implode(', ', array_slice($firstToSellSerials, 0, 3))) ?>
                                        </p>
                                    <?php else: ?>
                                        <p class="text-[11px] text-gray-400 mt-1">First to sell product: —</p>
                                    <?php endif; ?>
                                    <?php if ($expiredQty > 0): ?>
                                        <p class="text-[11px] text-rose-600 mt-0.5">
                                            Expired: <?= number_format($expiredQty) ?> pcs
                                        </p>
                                    <?php endif; ?>
                                </td>

                                <td class="px-2 lg:pl-2.5 lg:pr-3 xl:pl-3 xl:pr-3.5 py-3.5 text-[#1a1a1a] align-middle break-words">
                                    <?= esc($product['category_name'] ?? '—') ?>
                                </td>

                                <td class="px-3 lg:px-4 xl:px-5 py-3.5 text-gray-500 tabular-nums font-semibold align-middle">
                                    <?= $previousStock !== null ? number_format($previousStock) : '—' ?>
                                </td>

                                <td class="px-3 lg:px-4 xl:px-5 py-3.5 text-[#1a1a1a] tabular-nums font-semibold align-middle">
                                    <?= number_format($stock) ?>
                                </td>

                                <td class="hidden xl:table-cell px-3 lg:px-4 xl:px-5 py-3.5 text-red-600 tabular-nums font-semibold align-middle">
                                    <?= number_format((int) ($product['qty_taken'] ?? 0)) ?>
                                </td>

                                <td class="hidden xl:table-cell px-3 lg:px-4 xl:px-5 py-3.5 text-emerald-600 tabular-nums font-semibold align-middle">
                                    +<?= number_format((int) ($product['qty_added'] ?? 0)) ?>
                                </td>

                                <td class="px-3 lg:px-4 xl:px-5 py-3.5 align-middle">
                                    <span class="inline-flex items-center <?= $statusMeta['class'] ?> px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap">
                                        <?= $statusMeta['label'] ?>
                                    </span>
                                </td>

                                <td class="px-3 lg:px-4 xl:px-5 py-3.5 align-middle">
                                    <div class="flex items-center gap-1.5 flex-wrap xl:flex-nowrap">
                                        <button type="button" onclick="selectInventoryProduct(<?= (int) $product['product_id'] ?>)"
                                                class="inline-flex items-center justify-center gap-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 px-2.5 py-1.5 rounded-lg text-[11px] font-medium transition-all shadow-sm whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[14px] leading-none">info</span>
                                            Details
                                        </button>
                                        <button type="button"
                                            data-id="<?= esc($product['product_id']) ?>"
                                            data-name="<?= esc($product['item_name']) ?>"
                                            data-stock="<?= (int) $product['stock'] ?>"
                                            data-has-expiry="<?= !empty($product['has_expiry_date']) ? '1' : '0' ?>"
                                            onclick="openRestockModal(this)"
                                            class="inline-flex items-center justify-center gap-1 bg-emerald-500 hover:bg-emerald-600 text-white px-2.5 py-1.5 rounded-lg text-[11px] font-medium transition-all shadow-sm whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[14px] leading-none">add_circle</span>
                                            Restock
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php // ── Table footer ───────────────────────────────────── ?>
        <?php if (!empty($products)): ?>
            <div class="px-5 py-3 border-t border-gray-100">
                <p class="text-gray-400 text-xs">
                    Showing <span class="text-gray-500 font-medium"><?= count($products) ?></span>
                    <?= count($products) === 1 ? 'product' : 'products' ?>
                    <?php if ($search !== '' || $statusFilter !== ''): ?>matching your filters<?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

    </div><!-- /table card -->

</div><!-- /page -->


<?php // ══════════════════════════════════════════════════════════════
      // ── Inventory Details Modal
      // ══════════════════════════════════════════════════════════════ ?>
<div id="inventoryDetailsModal" class="fixed inset-0 z-[9998] hidden" aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-[2px]" onclick="closeInventoryDetailsModal()"></div>

    <div class="absolute inset-0 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="relative inventory-details-shell rounded-3xl shadow-2xl w-full max-w-6xl max-h-[92vh] overflow-hidden">

            <div class="px-5 sm:px-6 py-4 border-b border-gray-200 bg-white">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.18em] text-emerald-600 font-semibold">Inventory Intelligence</p>
                        <h2 class="text-xl sm:text-2xl font-black text-[#0f172a] leading-tight">Product Inventory Details</h2>
                        <p class="text-gray-500 text-xs sm:text-sm mt-1">Review stock posture, movement, and next serial priorities.</p>
                    </div>
                    <button type="button" onclick="closeInventoryDetailsModal()"
                            class="flex-shrink-0 rounded-lg border border-gray-200 text-gray-500 hover:text-[#0f172a] hover:bg-gray-50 transition-colors p-1.5">
                        <span class="material-symbols-outlined text-xl leading-none">close</span>
                    </button>
                </div>
            </div>

            <div class="grid lg:grid-cols-[320px,minmax(0,1fr)] max-h-[calc(92vh-84px)] overflow-y-auto">
                <aside class="inventory-details-aside border-b lg:border-b-0 lg:border-r border-gray-200 p-4 sm:p-5 space-y-3">
                    <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                        <p class="text-slate-500 text-xs uppercase tracking-wider font-semibold mb-1">Product</p>
                        <p id="detailProductName" class="text-[#0f172a] font-bold text-base leading-snug">-</p>
                        <p id="detailCategory" class="text-slate-500 text-xs mt-1">-</p>
                    </div>

                    <div class="rounded-2xl border border-indigo-100 bg-indigo-50 px-4 py-3">
                        <p class="text-indigo-600 text-xs uppercase tracking-wider font-semibold mb-1">First To Sell Product</p>
                        <p id="detailFirstToSellSerial" class="text-indigo-700 font-black text-xl tabular-nums leading-tight">-</p>
                        <p id="detailFirstToSellList" class="text-indigo-500 text-xs mt-1 break-words">No in-stock serial yet</p>
                        <p id="detailFirstToSellExpiry" class="text-indigo-500 text-xs mt-1">Expiry date: —</p>
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-amber-50 px-4 py-3 text-xs text-amber-700 leading-relaxed">
                        <p class="font-semibold mb-1 uppercase tracking-wider text-amber-600">Stock Flow</p>
                        <span id="detailStockFlowText">Current stock updates as quantities are added (stock in) and deducted (stock out).</span>
                    </div>
                </aside>

                <section class="p-4 sm:p-5 space-y-4">
                    <div class="grid grid-cols-2 xl:grid-cols-3 gap-3">
                        <div class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3">
                            <p class="text-gray-500 text-xs mb-1">Current Stock</p>
                            <p id="detailCurrentStock" class="text-[#111827] font-black text-3xl tabular-nums leading-tight">0</p>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3">
                            <p class="text-slate-500 text-xs mb-1">Previous Stock</p>
                            <p id="detailPreviousStock" class="text-slate-700 font-black text-3xl tabular-nums leading-tight">-</p>
                            <p class="text-slate-500 text-xs mt-0.5">Before latest restock</p>
                        </div>
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3">
                            <p class="text-amber-600 text-xs mb-1">Stock Alert</p>
                            <p id="detailStockAlert" class="text-amber-700 font-black text-3xl tabular-nums leading-tight">0</p>
                            <p class="text-amber-500 text-xs mt-0.5">Minimum safe stock level</p>
                        </div>
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl px-4 py-3">
                            <p class="text-rose-600 text-xs mb-1">Today Load-Cell Stock Out</p>
                            <p id="detailTodayLoadCellStockOut" class="text-rose-700 font-black text-3xl tabular-nums leading-tight">0</p>
                            <p class="text-rose-500 text-xs mt-0.5">Detected from shelf readings today</p>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-2xl px-4 py-3">
                            <p class="text-red-500 text-xs mb-1">Qty Taken (Stock Out)</p>
                            <p id="detailQtyTaken" class="text-red-600 font-black text-3xl tabular-nums leading-tight">0</p>
                            <p id="detailBreakdown" class="text-red-400 text-xs mt-0.5">Sold: 0 | Replaced: 0</p>
                        </div>
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-4 py-3">
                            <p class="text-emerald-500 text-xs mb-1">Qty Added (Stock In)</p>
                            <p id="detailQtyAdded" class="text-emerald-600 font-black text-3xl tabular-nums leading-tight">0</p>
                            <p class="text-emerald-400 text-xs mt-0.5">From restock entries</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">
                        <div class="px-4 py-3 bg-slate-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h3 class="text-sm font-semibold text-[#0f172a]">Activity Log</h3>
                            <div class="flex items-center gap-2 flex-wrap">
                                <button type="button" data-activity-filter="all"
                                        class="activity-filter-btn px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500 text-white">All</button>
                                <button type="button" data-activity-filter="stock_in"
                                        class="activity-filter-btn px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white border border-gray-200 text-gray-500 hover:bg-gray-50">Stock In</button>
                                <button type="button" data-activity-filter="stock_out"
                                        class="activity-filter-btn px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white border border-gray-200 text-gray-500 hover:bg-gray-50">Stock Out</button>
                            </div>
                        </div>
                        <div id="detailActivityLog" class="max-h-72 overflow-y-auto divide-y divide-gray-100">
                            <div class="px-4 py-4 text-sm text-gray-400">Select a product to load activity logs.</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>


<?php // ══════════════════════════════════════════════════════════════
      // ── Restock Modal
      // ══════════════════════════════════════════════════════════════ ?>
<div id="restockModal" class="fixed inset-0 z-[9999] hidden" aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-black/40" onclick="closeRestockModal()"></div>

    <div class="absolute inset-0 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="relative bg-white border border-gray-200 rounded-2xl shadow-2xl w-full max-w-md max-h-[90vh] overflow-y-auto">

            <div class="p-4 sm:p-6">
                <?php // Header ?>
                <div class="flex items-start justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-[#1a1a1a]">Restock Product</h2>
                        <p id="modalProductName" class="text-gray-400 text-sm mt-0.5"></p>
                    </div>
                    <button type="button" onclick="closeRestockModal()"
                            class="flex-shrink-0 text-gray-400 hover:text-[#1a1a1a] transition-colors">
                        <span class="material-symbols-outlined text-xl leading-none">close</span>
                    </button>
                </div>

                <?php // Current stock indicator ?>
                <div class="bg-gray-50 rounded-xl px-4 py-3 mb-5 flex items-center justify-between border border-gray-100">
                    <span class="text-gray-400 text-xs font-medium">Current Stock</span>
                    <span id="modalCurrentStock" class="text-[#1a1a1a] font-bold tabular-nums text-sm"></span>
                </div>

                <form id="restockForm" action="<?= site_url('cashier/inventory/restock') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id"           id="modalProductId" />
                    <input type="hidden" name="restock_source"       id="modalRestockSource" value="manual" />
                    <input type="hidden" name="measured_weight_grams" id="modalMeasuredWeight" value="" />

                    <div class="space-y-4">

                        <?php // Expiry dates ?>
                        <div id="restockDateFields" class="grid grid-cols-1 sm:grid-cols-2 gap-3 hidden">
                            <div>
                                <label class="block text-gray-500 text-xs font-semibold mb-1.5 uppercase tracking-wider">
                                    Manufactured Date
                                </label>
                                <input type="date" name="manufactured_date" id="restockManufacturedDate"
                                       class="w-full bg-white border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-xl
                                              focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30
                                              transition-all placeholder-gray-400 shadow-sm text-sm" />
                            </div>
                            <div>
                                <label class="block text-gray-500 text-xs font-semibold mb-1.5 uppercase tracking-wider">
                                    Expiry Date
                                </label>
                                <input type="date" name="expiry_date" id="restockExpiryDate"
                                       class="w-full bg-white border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-xl
                                              focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30
                                              transition-all placeholder-gray-400 shadow-sm text-sm" />
                            </div>
                        </div>

                        <?php // Load cell box ?>
                        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                                <p class="text-xs font-semibold text-emerald-700">Load Cell Auto Restock</p>
                                <div class="flex items-center gap-2">
                                    <label for="loadCellPlatform" class="text-[11px] text-emerald-700 whitespace-nowrap">Platform</label>
                                    <select id="loadCellPlatform" name="load_cell_platform"
                                            class="bg-white border border-emerald-200 text-emerald-800 rounded-lg text-xs px-2 py-1 focus:outline-none focus:ring-2 focus:ring-emerald-300">
                                        <option value="1">Shelf 1</option>
                                        <option value="2">Shelf 2</option>
                                    </select>
                                </div>
                            </div>
                            <p class="text-[11px] text-emerald-600 mb-3">Select the product first, place items on the selected load-cell platform, then read weight.</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <button type="button" id="readLoadCellBtn"
                                        class="inline-flex items-center gap-1.5 bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shadow-sm whitespace-nowrap">
                                    <span class="material-symbols-outlined text-[15px] leading-none">scale</span>
                                    Read Load Cell
                                </button>
                                <label class="inline-flex items-center gap-2 text-[11px] text-emerald-700 select-none cursor-pointer">
                                    <input type="checkbox" id="loadCellAutoApply" class="accent-emerald-600" checked>
                                    Auto-apply when stable
                                </label>
                            </div>
                            <div id="loadCellResult" class="mt-3 hidden text-[11px] rounded-lg border border-emerald-200 bg-white px-3 py-2 text-emerald-700 break-words"></div>
                        </div>

                        <?php // Qty ?>
                        <div>
                            <label class="block text-gray-500 text-xs font-semibold mb-1.5 uppercase tracking-wider">
                                Quantity to Add
                            </label>
                            <input type="number" name="quantity" id="restockQty" min="1" placeholder="e.g. 50" required
                                   class="w-full bg-white border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-xl
                                          focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30
                                          transition-all placeholder-gray-400 shadow-sm text-sm" />
                        </div>

                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" onclick="closeRestockModal()"
                                class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-xl text-sm font-medium transition-all shadow-sm">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-2.5 rounded-xl text-sm font-semibold transition-all shadow-sm">
                            Confirm Restock
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


<?php // ── Scripts ────────────────────────────────────────────────── ?>
<script>
    // ── Flash messages ──────────────────────────────────────────────
    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error',   title: 'Oops...',   text: '<?= esc(session()->getFlashdata('error')) ?>',   confirmButtonColor: '#10b981', background: '#fff', color: '#1a1a1a' });
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({ icon: 'success', title: 'Success!',  text: '<?= esc(session()->getFlashdata('success')) ?>', confirmButtonColor: '#10b981', background: '#fff', color: '#1a1a1a' });
    <?php endif; ?>

    // ── Data ────────────────────────────────────────────────────────
    const inventoryDetailsList = <?= json_encode(array_map(static fn($p) => [
        'product_id'    => (int)    ($p['product_id']    ?? 0),
        'item_name'     => (string) ($p['item_name']     ?? ''),
        'category_name' => (string) ($p['category_name'] ?? '—'),
        'low_stock_alert' => (int)  ($p['low_stock_alert'] ?? 0),
        'today_load_cell_stock_out' => (int) ($p['today_load_cell_stock_out'] ?? 0),
        'stock'         => (int)    ($p['stock']         ?? 0),
        'previous_stock' => isset($p['previous_stock']) ? (int) $p['previous_stock'] : null,
        'qty_taken'     => (int)    ($p['qty_taken']     ?? 0),
        'qty_added'     => (int)    ($p['qty_added']     ?? 0),
        'qty_sold'      => (int)    ($p['qty_sold']      ?? 0),
        'qty_replaced'  => (int)    ($p['qty_replaced']  ?? 0),
        'first_to_sell_serial' => !empty($p['first_to_sell_serial']) ? (string) $p['first_to_sell_serial'] : null,
        'first_to_sell_serials' => array_values(array_filter(
            array_map(static fn($serial): string => (string) $serial, (array) ($p['first_to_sell_serials'] ?? [])),
            static fn(string $serial): bool => $serial !== ''
        )),
        'fifo_next_qty' => (int)    ($p['fifo_next_qty'] ?? 0),
        'fifo_batch_count' => (int) ($p['fifo_batch_count'] ?? 0),
        'fifo_next_expiry' => !empty($p['fifo_next_expiry']) ? (string) $p['fifo_next_expiry'] : null,
        'configured_expiry_date' => !empty($p['configured_expiry_date']) ? (string) $p['configured_expiry_date'] : null,
        'has_expiry_date' => !empty($p['has_expiry_date']),
        'expired_qty' => (int) ($p['expired_qty'] ?? 0),
        'earliest_expired_date' => !empty($p['earliest_expired_date']) ? (string) $p['earliest_expired_date'] : null,
    ], $products), JSON_UNESCAPED_UNICODE) ?>;

    const inventoryDetailsById      = Object.fromEntries(inventoryDetailsList.map(item => [String(item.product_id), item]));
    const inventoryActivityUrlBase  = '<?= base_url('cashier/inventory/activity/') ?>';
    const inventoryLoadCellUrl      = '<?= base_url('cashier/inventory/load-cell') ?>';

    let activityRequestToken    = 0;
    let currentActivityFilter   = 'all';
    let currentActivityLogs     = [];
    let loadCellReadInProgress  = false;
    let loadCellPollTimer       = null;
    let loadCellLastStableKey   = '';
    let loadCellStableHits      = 0;
    let loadCellLastAppliedKey  = '';
    let autoRestockInProgress   = false;

    // ── Helpers ─────────────────────────────────────────────────────
    function formatQty(v) { return Number(v || 0).toLocaleString('en-PH'); }

    function formatExpiryDate(dateStr) {
        if (!dateStr) return 'No expiry date';
        const d = new Date(dateStr);
        return isNaN(d) ? dateStr : d.toLocaleDateString('en-PH', { month:'short', day:'2-digit', year:'numeric' });
    }

    function formatActivityDate(dateStr) {
        if (!dateStr) return '-';
        const d = new Date(dateStr);
        return isNaN(d) ? dateStr : d.toLocaleString('en-PH', { month:'short', day:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit' });
    }

    function getActivityBadge(type) {
        if (type === 'stock_in')          return '<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600">Stock In</span>';
        if (type === 'stock_out_replace') return '<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-600">Stock Out (Replace)</span>';
        return '<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600">Stock Out (Sale)</span>';
    }

    function esc(str) { return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

    // ── Activity log ─────────────────────────────────────────────────
    function applyActivityFilter(logs, filter) {
        if (filter === 'stock_in')  return logs.filter(l => l.activity_type === 'stock_in');
        if (filter === 'stock_out') return logs.filter(l => l.activity_type === 'stock_out_sale' || l.activity_type === 'stock_out_replace');
        return logs;
    }

    function updateActivityFilterButtons() {
        document.querySelectorAll('.activity-filter-btn').forEach(btn => {
            const active = btn.dataset.activityFilter === currentActivityFilter;
            btn.classList.toggle('bg-emerald-500', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('border', !active);
            btn.classList.toggle('border-gray-200', !active);
            btn.classList.toggle('text-gray-500', !active);
            btn.classList.toggle('hover:bg-gray-50', !active);
        });
    }

    function renderActivityLog(logs) {
        const container = document.getElementById('detailActivityLog');
        if (!container) return;
        const filtered = applyActivityFilter(logs, currentActivityFilter);
        if (!filtered.length) {
            container.innerHTML = '<div class="px-4 py-4 text-sm text-gray-400">No activity log found for this product.</div>';
            return;
        }
        container.innerHTML = filtered.map(log => {
            const qty       = Number(log.quantity_change || 0);
            const qtyClass  = qty >= 0 ? 'text-emerald-600' : 'text-red-600';
            const qtyPrefix = qty >= 0 ? '+' : '';
            const notesHtml = log.notes ? `<p class="text-xs text-gray-400 mt-1">${esc(log.notes)}</p>` : '';
            return `<div class="px-4 py-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            ${getActivityBadge(log.activity_type)}
                            <span class="text-xs text-gray-400">${formatActivityDate(log.activity_at)}</span>
                        </div>
                        <p class="text-sm text-[#1a1a1a] mt-1">${esc(log.description || '')}</p>
                        ${notesHtml}
                    </div>
                    <div class="text-sm font-bold tabular-nums flex-shrink-0 ${qtyClass}">${qtyPrefix}${formatQty(qty)}</div>
                </div>
            </div>`;
        }).join('');
    }

    async function loadProductActivityLog(productId) {
        const container = document.getElementById('detailActivityLog');
        if (!container) return;
        const token = ++activityRequestToken;
        currentActivityLogs = [];
        container.innerHTML = '<div class="px-4 py-4 text-sm text-gray-400">Loading activity log…</div>';
        try {
            const res    = await fetch(`${inventoryActivityUrlBase}${productId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const result = await res.json();
            if (token !== activityRequestToken) return;
            if (!res.ok || result.status !== 'success') { container.innerHTML = '<div class="px-4 py-4 text-sm text-red-500">Failed to load activity log.</div>'; return; }
            currentActivityLogs = Array.isArray(result.logs) ? result.logs : [];
            renderActivityLog(currentActivityLogs);
        } catch {
            if (token !== activityRequestToken) return;
            container.innerHTML = '<div class="px-4 py-4 text-sm text-red-500">Unable to load activity log.</div>';
        }
    }

    // ── Details modal helpers ────────────────────────────────────────
    function updateInventoryDetails(productId) {
        const d = inventoryDetailsById[String(productId)];
        if (!d) {
            ['detailProductName','detailCategory','detailCurrentStock','detailPreviousStock','detailFirstToSellSerial','detailFirstToSellList','detailFirstToSellExpiry','detailStockAlert','detailTodayLoadCellStockOut','detailQtyTaken','detailQtyAdded','detailBreakdown','detailStockFlowText']
                .forEach(id => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    if (id === 'detailCurrentStock' || id === 'detailStockAlert' || id === 'detailTodayLoadCellStockOut' || id === 'detailQtyTaken' || id === 'detailQtyAdded') {
                        el.textContent = '0';
                        return;
                    }
                    if (id === 'detailFirstToSellExpiry') {
                        el.textContent = 'Expiry date: —';
                        return;
                    }
                    el.textContent = '—';
                });
            const log = document.getElementById('detailActivityLog');
            if (log) log.innerHTML = '<div class="px-4 py-4 text-sm text-gray-400">No product selected.</div>';
            return;
        }
        const firstToSellSerial = d.first_to_sell_serial || '—';
        const firstToSellSerials = Array.isArray(d.first_to_sell_serials) ? d.first_to_sell_serials.filter(Boolean) : [];
        const earliestExpiredDate = d.earliest_expired_date ? formatExpiryDate(d.earliest_expired_date) : '';
        const nextExpiryDate = d.fifo_next_expiry ? formatExpiryDate(d.fifo_next_expiry) : '';
        const configuredExpiryDate = d.configured_expiry_date ? formatExpiryDate(d.configured_expiry_date) : '';
        const displayExpiryDate = earliestExpiredDate !== ''
            ? earliestExpiredDate
            : (nextExpiryDate !== '' ? nextExpiryDate : (configuredExpiryDate !== '' ? configuredExpiryDate : '—'));
        document.getElementById('detailProductName').textContent   = d.item_name || '—';
        document.getElementById('detailCategory').textContent      = d.category_name || '—';
        document.getElementById('detailCurrentStock').textContent  = formatQty(d.stock);
        document.getElementById('detailPreviousStock').textContent = d.previous_stock !== null ? formatQty(d.previous_stock) : '—';
        document.getElementById('detailFirstToSellSerial').textContent = firstToSellSerial;
        document.getElementById('detailFirstToSellList').textContent = firstToSellSerials.length > 0
            ? firstToSellSerials.join(', ')
            : 'No in-stock serial yet';
        document.getElementById('detailFirstToSellExpiry').textContent = `Expiry date: ${displayExpiryDate}`;
        document.getElementById('detailStockAlert').textContent    = d.low_stock_alert > 0 ? formatQty(d.low_stock_alert) : '—';
        document.getElementById('detailTodayLoadCellStockOut').textContent = formatQty(d.today_load_cell_stock_out || 0);
        document.getElementById('detailQtyTaken').textContent      = formatQty(d.qty_taken);
        document.getElementById('detailQtyAdded').textContent      = `+${formatQty(d.qty_added)}`;
        document.getElementById('detailBreakdown').textContent     = `Sold: ${formatQty(d.qty_sold)} | Replaced: ${formatQty(d.qty_replaced)}`;
        document.getElementById('detailStockFlowText').textContent = `${d.item_name}: Stock In +${formatQty(d.qty_added)} minus Stock Out ${formatQty(d.qty_taken)}. Current stock is ${formatQty(d.stock)}. Next product to sell is ${firstToSellSerial}.`;
        loadProductActivityLog(productId);
    }

    function selectInventoryProduct(productId) {
        currentActivityFilter = 'all';
        updateActivityFilterButtons();
        updateInventoryDetails(productId);
        openInventoryDetailsModal();
    }

    function openInventoryDetailsModal() {
        document.getElementById('inventoryDetailsModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeInventoryDetailsModal() {
        document.getElementById('inventoryDetailsModal').classList.add('hidden');
        currentActivityFilter = 'all';
        updateActivityFilterButtons();
        if (document.getElementById('restockModal')?.classList.contains('hidden')) {
            document.body.style.overflow = '';
        }
    }

    // ── Restock modal ────────────────────────────────────────────────
    function openRestockModal(btn) {
        document.getElementById('modalProductId').value     = btn.dataset.id;
        document.getElementById('modalProductName').textContent = btn.dataset.name;
        document.getElementById('modalCurrentStock').textContent = btn.dataset.stock;
        const dateFields = document.getElementById('restockDateFields');
        const manufacturedInput = document.getElementById('restockManufacturedDate');
        const expiryInput = document.getElementById('restockExpiryDate');
        const hasExpiry = String(btn.dataset.hasExpiry || '0') === '1';
        document.getElementById('restockQty').value         = '';
        document.getElementById('modalRestockSource').value = 'manual';
        document.getElementById('modalMeasuredWeight').value = '';
        manufacturedInput.value = '';
        expiryInput.value = '';
        if (dateFields) {
            dateFields.classList.toggle('hidden', !hasExpiry);
        }
        if (manufacturedInput) manufacturedInput.required = hasExpiry;
        if (expiryInput) expiryInput.required = hasExpiry;
        const box = document.getElementById('loadCellResult');
        if (box) {
            box.classList.add('hidden');
            box.classList.remove('text-red-600','border-red-200');
            box.classList.add('text-emerald-700','border-emerald-200');
            box.textContent = '';
        }
        document.getElementById('restockModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        startLoadCellAutoPolling();
        setTimeout(() => document.getElementById('restockQty').focus(), 50);
    }

    function closeRestockModal() {
        document.getElementById('restockModal').classList.add('hidden');
        stopLoadCellAutoPolling();
        const dateFields = document.getElementById('restockDateFields');
        const manufacturedInput = document.getElementById('restockManufacturedDate');
        const expiryInput = document.getElementById('restockExpiryDate');
        if (dateFields) {
            dateFields.classList.add('hidden');
        }
        if (manufacturedInput) manufacturedInput.required = false;
        if (expiryInput) expiryInput.required = false;
        if (document.getElementById('inventoryDetailsModal')?.classList.contains('hidden')) {
            document.body.style.overflow = '';
        }
    }

    // ── Load cell ────────────────────────────────────────────────────
    function stopLoadCellAutoPolling() {
        if (loadCellPollTimer) { clearInterval(loadCellPollTimer); loadCellPollTimer = null; }
        loadCellLastStableKey = ''; loadCellStableHits = 0; autoRestockInProgress = false;
    }

    function startLoadCellAutoPolling() {
        stopLoadCellAutoPolling();
        setTimeout(() => {
            if (!document.getElementById('restockModal')?.classList.contains('hidden')) readLoadCellForRestock(true);
        }, 250);
        loadCellPollTimer = setInterval(() => {
            if (document.getElementById('restockModal')?.classList.contains('hidden')) { stopLoadCellAutoPolling(); return; }
            readLoadCellForRestock(true);
        }, 2500);
    }

    async function readLoadCellForRestock(silent = false) {
        if (loadCellReadInProgress) return;
        const productId = document.getElementById('modalProductId')?.value;
        const platform  = document.getElementById('loadCellPlatform')?.value || '1';
        const resultBox = document.getElementById('loadCellResult');
        const qtyInput  = document.getElementById('restockQty');
        const readBtn   = document.getElementById('readLoadCellBtn');

        if (!productId) {
            if (silent) return;
            Swal.fire({ icon:'error', title:'No Product Selected', text:'Please select a product before reading from load cell.', confirmButtonColor:'#10b981' });
            return;
        }

        loadCellReadInProgress = true;
        if (readBtn) { readBtn.disabled = true; readBtn.innerHTML = '<span class="material-symbols-outlined text-[15px] leading-none animate-spin">progress_activity</span>Reading…'; }

        try {
            const url = new URL(inventoryLoadCellUrl, window.location.origin);
            url.searchParams.set('product_id', productId);
            url.searchParams.set('platform', platform);
            const res     = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const payload = await res.json();
            if (!res.ok || payload.status !== 'success') throw new Error(payload.message || 'Failed to read load-cell data.');

            const measured    = Number(payload.measured_weight_grams || 0).toFixed(3);
            const unitWeight  = Number(payload.unit_weight_grams     || 0).toFixed(3);
            const computedQty = Number(payload.computed_quantity      || 0);
            const tolerance   = Number(payload.tolerance_percent      || 0).toFixed(2);

            qtyInput.value = computedQty;
            document.getElementById('modalRestockSource').value  = 'load_cell';
            document.getElementById('modalMeasuredWeight').value = measured;

            if (resultBox) {
                resultBox.classList.remove('hidden','text-red-600','border-red-200');
                resultBox.classList.add('text-emerald-700','border-emerald-200');
                resultBox.innerHTML = `Weight: <strong>${measured} g</strong> | Unit: <strong>${unitWeight} g</strong> | Tolerance: <strong>${tolerance}%</strong> | Qty: <strong>${computedQty}</strong>`;
            }

            const stableKey = `${platform}|${measured}|${computedQty}`;
            if (stableKey === loadCellLastStableKey) { loadCellStableHits++; } else { loadCellLastStableKey = stableKey; loadCellStableHits = 1; }

            const autoApply = document.getElementById('loadCellAutoApply')?.checked === true;
            if (autoApply && !autoRestockInProgress && computedQty > 0 && loadCellStableHits >= 2 && stableKey !== loadCellLastAppliedKey) {
                autoRestockInProgress    = true;
                loadCellLastAppliedKey   = stableKey;
                const form = document.getElementById('restockForm');
                if (form) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Applying Auto Restock…'; }
                    form.requestSubmit();
                }
                return;
            }
        } catch (error) {
            document.getElementById('modalRestockSource').value  = 'manual';
            document.getElementById('modalMeasuredWeight').value = '';
            if (resultBox) {
                resultBox.classList.remove('hidden','text-emerald-700','border-emerald-200');
                resultBox.classList.add('text-red-600','border-red-200');
                resultBox.textContent = String(error.message || 'Unable to read load-cell data.');
            }
            if (silent) return;
        } finally {
            if (readBtn) {
                readBtn.disabled = false;
                readBtn.innerHTML = '<span class="material-symbols-outlined text-[15px] leading-none">scale</span>Read Load Cell';
            }
            loadCellReadInProgress = false;
        }
    }

    // ── Move modals to body to prevent stacking-context clipping ────
    ['inventoryDetailsModal','restockModal'].forEach(id => {
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) document.body.appendChild(el);
    });

    // ── Wire up filter buttons ───────────────────────────────────────
    document.querySelectorAll('.activity-filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            currentActivityFilter = this.dataset.activityFilter || 'all';
            updateActivityFilterButtons();
            renderActivityLog(currentActivityLogs);
        });
    });
    updateActivityFilterButtons();

    // ── Wire up load cell read button ────────────────────────────────
    document.getElementById('readLoadCellBtn')?.addEventListener('click', () => readLoadCellForRestock(false));

    // ── Debounced live search ────────────────────────────────────────
    (function () {
        const input = document.getElementById('searchInput');
        if (!input) return;
        let timer;
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const url    = new URL(window.location.href);
                const q      = input.value.trim();
                const status = new URLSearchParams(window.location.search).get('status');
                q      ? url.searchParams.set('search', q)      : url.searchParams.delete('search');
                status ? url.searchParams.set('status', status) : url.searchParams.delete('status');
                window.location.href = url.toString();
            }, 420);
        });
    })();

    // ── Escape key closes modals ─────────────────────────────────────
    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;
        closeRestockModal();
        closeInventoryDetailsModal();
    });
</script>

<?= $this->endSection() ?>