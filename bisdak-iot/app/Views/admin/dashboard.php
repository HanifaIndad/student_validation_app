<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<?php
    $todaySales   = $todaySales   ?? 0;
    $todayTxns    = $todayTxns    ?? 0;
    $todayItemsSold = $todayItemsSold ?? 0;
    $todayProfit  = $todayProfit  ?? 0;
    $monthlySales = $monthlySales ?? 0;
    $totalItems   = $totalItems   ?? 0;
    $inStockCount = $inStockCount ?? 0;
    $lowStockCount= $lowStockCount?? 0;
    $outOfStockCount = $outOfStockCount ?? 0;
    $totalStaff   = $totalStaff   ?? 0;
    $staffOnDuty  = $staffOnDuty  ?? 0;
    $totalCustomers = $totalCustomers ?? 0;
    $damageItemCount = $damageItemCount ?? 0;
    $recentTransactions = $recentTransactions ?? [];
    $topProducts  = $topProducts  ?? [];
    $lowStockItems= $lowStockItems?? [];
    $categoryStats= $categoryStats ?? [];
?>

<!-- ── Page Header ─────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-2">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">
            Good <?= date('H') < 12 ? 'morning' : (date('H') < 18 ? 'afternoon' : 'evening') ?>,
            <?= esc(session()->get('first_name')) ?>! 👋
        </h1>
        <p class="text-sm text-gray-400 mt-0.5"><?= date('l, F j, Y') ?> &mdash; Here's what's happening today.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('admin/reports/sales') ?>"
           class="flex items-center gap-1.5 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold uppercase rounded-lg transition-colors shadow-sm">
            <span class="material-symbols-outlined text-sm">bar_chart</span> View Reports
        </a>
        <a href="<?= base_url('admin/products/add') ?>"
           class="flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-gray-50 border border-gray-200 text-[#1a1a1a] text-xs font-bold uppercase rounded-lg transition-colors shadow-sm">
            <span class="material-symbols-outlined text-sm">add</span> Add Item
        </a>
    </div>
</div>

<!-- ── KPI Cards ─────────────────────────────────────────────────── -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

    <!-- Today's Revenue -->
    <div class="col-span-2 lg:col-span-1 bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Today's Sales</span>
                <span class="material-symbols-outlined text-white/60 text-lg">payments</span>
            </div>
            <p class="text-3xl font-extrabold leading-none">₱<?= number_format($todaySales, 2) ?></p>
            <p class="text-emerald-100 text-xs mt-2 flex items-center gap-1">
                <span class="material-symbols-outlined text-[13px]">receipt_long</span>
                <?= $todayTxns ?> transaction<?= $todayTxns != 1 ? 's' : '' ?> today
            </p>
        </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">This Month</span>
                <span class="material-symbols-outlined text-white/60 text-lg">trending_up</span>
            </div>
            <p class="text-2xl font-extrabold leading-none">₱<?= number_format($monthlySales, 0) ?></p>
            <p class="text-emerald-100 text-xs mt-2"><?= date('F Y') ?></p>
        </div>
    </div>

    <!-- Total Items -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Products</span>
                <span class="material-symbols-outlined text-white/60 text-lg">inventory_2</span>
            </div>
            <p class="text-2xl font-extrabold leading-none"><?= $totalItems ?></p>
            <div class="flex items-center gap-2 mt-2 flex-wrap">
                <?php if ($lowStockCount > 0): ?>
                <span class="inline-flex items-center gap-0.5 text-[10px] font-bold text-amber-900 bg-amber-300 px-1.5 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-[11px]">warning</span> <?= $lowStockCount ?> low
                </span>
                <?php endif; ?>
                <?php if ($outOfStockCount > 0): ?>
                <span class="inline-flex items-center gap-0.5 text-[10px] font-bold text-red-900 bg-red-300 px-1.5 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-[11px]">cancel</span> <?= $outOfStockCount ?> out
                </span>
                <?php endif; ?>
                <?php if ($lowStockCount === 0 && $outOfStockCount === 0): ?>
                <span class="inline-flex items-center gap-0.5 text-[10px] font-bold text-emerald-100 bg-white/20 px-1.5 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-[11px]">check_circle</span> All good
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Today's Profit -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Today's Profit</span>
                <span class="material-symbols-outlined text-white/60 text-lg">trending_up</span>
            </div>
            <p class="text-2xl font-extrabold leading-none">₱<?= number_format($todayProfit, 2) ?></p>
            <p class="text-emerald-100 text-xs mt-2">Net profit for <?= date('M d, Y') ?></p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
    <!-- Customers -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Customers</span>
                <span class="material-symbols-outlined text-white/60 text-lg">group</span>
            </div>
            <p class="text-2xl font-extrabold leading-none"><?= $totalCustomers ?> <span class="text-sm font-medium text-emerald-100">total</span></p>
            <p class="text-emerald-100 text-xs mt-2">Registered customers in the system</p>
        </div>
    </div>

    <!-- Cashier Active -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Cashier Active</span>
                <span class="material-symbols-outlined text-white/60 text-lg">badge</span>
            </div>
            <p class="text-2xl font-extrabold leading-none"><?= $staffOnDuty ?></p>
            <p class="text-emerald-100 text-xs mt-2">
                <span class="font-bold text-white"><?= $staffOnDuty ?></span>/<?= $totalStaff ?> cashiers active
            </p>
        </div>
    </div>

    <!-- Items Sold -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Items Sold</span>
                <span class="material-symbols-outlined text-white/60 text-lg">inventory_2</span>
            </div>
            <p class="text-2xl font-extrabold leading-none"><?= number_format($todayItemsSold) ?></p>
            <p class="text-emerald-100 text-xs mt-2">Total items sold today</p>
        </div>
    </div>

    <!-- Damaged Items -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative">
            <div class="flex items-center justify-between mb-3">
                <span class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">Damaged Items</span>
                <span class="material-symbols-outlined text-white/60 text-lg">report_problem</span>
            </div>
            <p class="text-2xl font-extrabold leading-none"><?= number_format($damageItemCount) ?></p>
            <p class="text-emerald-100 text-xs mt-2">Total damaged quantity recorded</p>
        </div>
    </div>
</div>

<!-- ── Inventory Status Bar ───────────────────────────────────────── -->
<?php if ($totalItems > 0): ?>
<div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-400 text-lg">donut_large</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Inventory Health</h3>
        </div>
        <a href="<?= base_url('admin/items') ?>" class="text-xs text-emerald-600 font-semibold hover:underline">View all →</a>
    </div>
    <div class="flex rounded-full overflow-hidden h-3 bg-gray-100 gap-0.5">
        <?php $inPct = round($inStockCount/$totalItems*100); $lowPct = round($lowStockCount/$totalItems*100); $outPct = 100 - $inPct - $lowPct; ?>
        <?php if ($inPct > 0): ?>
        <div class="bg-emerald-500 transition-all" style="width:<?= $inPct ?>%"></div>
        <?php endif; ?>
        <?php if ($lowPct > 0): ?>
        <div class="bg-amber-400 transition-all" style="width:<?= $lowPct ?>%"></div>
        <?php endif; ?>
        <?php if ($outPct > 0): ?>
        <div class="bg-red-400 transition-all" style="width:<?= $outPct ?>%"></div>
        <?php endif; ?>
    </div>
    <div class="flex items-center gap-5 mt-2.5 text-[11px] font-semibold">
        <span class="flex items-center gap-1.5 text-emerald-600"><span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span><?= $inStockCount ?> In Stock</span>
        <span class="flex items-center gap-1.5 text-amber-600"><span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span><?= $lowStockCount ?> Low Stock</span>
        <span class="flex items-center gap-1.5 text-red-500"><span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span><?= $outOfStockCount ?> Out of Stock</span>
    </div>
</div>
<?php endif; ?>

<?php
    $chartLabels = json_encode(array_column($categoryStats, 'category_name'));
    $chartData   = json_encode(array_column($categoryStats, 'item_count'));
    $chartPalette = json_encode([
        '#10b981','#34d399','#6ee7b7','#a7f3d0',
        '#f59e0b','#fbbf24','#fb923c','#f87171',
        '#60a5fa','#818cf8','#a78bfa','#e879f9',
    ]);
?>

<!-- ── Bottom Grid: Category Chart + Top Products + Low Stock ───────── -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <!-- Category Items Chart -->
    <div class="lg:col-span-2 bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-400 text-lg">donut_large</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Items by Category</h3>
            </div>
            <a href="<?= base_url('admin/category-management') ?>" class="text-xs text-emerald-600 font-semibold hover:underline">Manage →</a>
        </div>

        <?php if (empty($categoryStats)): ?>
        <div class="flex flex-col items-center justify-center py-12 text-gray-300 gap-2">
            <span class="material-symbols-outlined text-5xl">category</span>
            <p class="text-sm text-gray-400">No categories found</p>
        </div>
        <?php else: ?>
        <div class="flex flex-col md:flex-row items-center gap-6 px-6 py-5">
            <!-- Pie chart -->
            <div class="flex-shrink-0" style="width:300px;height:300px">
                <canvas id="categoryChart" width="300" height="300"></canvas>
            </div>
            <!-- Legend -->
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-4 w-full">
                <?php
                $palette = ['#10b981','#34d399','#6ee7b7','#a7f3d0','#f59e0b','#fbbf24','#fb923c','#f87171','#60a5fa','#818cf8','#a78bfa','#e879f9'];
                foreach ($categoryStats as $i => $cat):
                    $color = $palette[$i % count($palette)];
                    $pct   = $totalItems > 0 ? round($cat['item_count'] / $totalItems * 100) : 0;
                ?>
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:<?= $color ?>"></span>
                    <span class="text-xs font-semibold text-[#1a1a1a] truncate flex-1"><?= esc($cat['category_name']) ?></span>
                    <span class="text-[12px] font-bold text-slate-800 flex-shrink-0"><?= $cat['item_count'] ?></span>
                    <span class="text-[12px] text-slate-1000 flex-shrink-0"><?= $pct ?>%</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right column -->
    <div class="flex flex-col gap-4">

        <!-- Top Products Today -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-400 text-lg">leaderboard</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Top Items Today</h3>
                </div>
            </div>
            <?php if (empty($topProducts)): ?>
            <div class="flex flex-col items-center justify-center py-8 text-gray-300 gap-2">
                <span class="material-symbols-outlined text-4xl">inventory_2</span>
                <p class="text-xs text-gray-400">No sales today</p>
            </div>
            <?php else: ?>
            <div class="divide-y divide-gray-50">
                <?php foreach ($topProducts as $i => $prod): ?>
                <div class="flex items-center gap-3 px-5 py-3">
                    <span class="text-[11px] font-extrabold text-gray-300 w-4 tabular-nums"><?= $i + 1 ?></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-[#1a1a1a] truncate"><?= esc($prod['product_name']) ?></p>
                        <p class="text-[10px] text-gray-400"><?= $prod['total_quantity'] ?> sold &middot; ₱<?= number_format($prod['total_revenue'], 0) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Low / Out of Stock Alert -->
        <?php if (!empty($lowStockItems)): ?>
        <div class="bg-white border border-amber-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-amber-100 bg-amber-50">
                <span class="material-symbols-outlined text-amber-500 text-lg">warning</span>
                <h3 class="text-sm font-bold text-amber-800">Stock Alerts</h3>
                <span class="ml-auto text-[11px] font-bold bg-amber-200 text-amber-700 rounded-full px-2 py-0.5"><?= count($lowStockItems) ?></span>
            </div>
            <div class="divide-y divide-amber-50">
                <?php foreach ($lowStockItems as $item): ?>
                <?php $isOut = $item['status'] === 'out_of_stock'; ?>
                <div class="flex items-center justify-between px-5 py-3">
                    <p class="text-xs font-semibold text-[#1a1a1a] truncate max-w-[120px]"><?= esc($item['item_name']) ?></p>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0
                        <?= $isOut ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-700' ?>">
                        <?= $isOut ? 'Out' : $item['stock'] . ' left' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="px-5 py-2.5 bg-amber-50 border-t border-amber-100">
                <a href="<?= base_url('admin/items') ?>" class="text-[11px] font-bold text-amber-700 hover:underline">Manage inventory →</a>
            </div>
        </div>
        <?php else: ?>
        <!-- Quick Actions (when no stock alerts) -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-bold text-[#1a1a1a] mb-3">Quick Actions</h3>
            <div class="flex flex-col gap-2">
                <a href="<?= base_url('admin/staff-management') ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 border border-gray-100 transition-colors">
                    <span class="material-symbols-outlined text-blue-500 text-lg">badge</span>
                    <span class="text-sm font-medium text-gray-700">Manage Staff</span>
                </a>
                <a href="<?= base_url('admin/category-management') ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 border border-gray-100 transition-colors">
                    <span class="material-symbols-outlined text-violet-500 text-lg">category</span>
                    <span class="text-sm font-medium text-gray-700">Categories</span>
                </a>
                <a href="<?= base_url('admin/damage-reports') ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 border border-gray-100 transition-colors">
                    <span class="material-symbols-outlined text-orange-500 text-lg">report_problem</span>
                    <span class="text-sm font-medium text-gray-700">Damage Reports</span>
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php if (!empty($categoryStats)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script>
(function () {
    const labels  = <?= $chartLabels ?>;
    const data    = <?= $chartData ?>;
    const palette = <?= $chartPalette ?>;
    const total   = data.reduce((a, b) => a + b, 0);

    const ctx = document.getElementById('categoryChart');
    if (!ctx) return;

    Chart.register(ChartDataLabels);

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels,
            datasets: [{
                data,
                backgroundColor: palette.slice(0, data.length),
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 8,
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label}: ${ctx.parsed} item${ctx.parsed !== 1 ? 's' : ''}`
                    }
                },
                datalabels: {
                    display: ctx => (ctx.dataset.data[ctx.dataIndex] / total) >= 0.03,
                    color: '#ffffff',
                    textStrokeColor: 'rgba(0,0,0,0.35)',
                    textStrokeWidth: 3,
                    font: { size: 12, weight: 'bold' },
                    formatter: (value) => {
                        const pct = Math.round(value / total * 100);
                        return `${value}\n${pct}%`;
                    },
                    textAlign: 'center',
                    anchor: 'center',
                    align: 'center',
                }
            },
            animation: { animateScale: true },
        }
    });
})();
</script>
<?php endif; ?>

<?= $this->endSection() ?>