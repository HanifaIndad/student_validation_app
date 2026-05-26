<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ─────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Sales Report</h1>
        <p class="text-sm text-gray-600 mt-0.5">Track revenue performance at <span class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <span class="material-symbols-outlined text-sm">calendar_today</span>
        <?= date('F d, Y') ?>
    </div>
</div>

<!-- ── Tab Navigation ──────────────────────────────────────────────── -->
<div class="flex gap-1 bg-gray-100 rounded-xl p-1 w-fit">
    <button onclick="switchTab('daily')" id="tab-daily"
        class="tab-btn px-5 py-2 text-xs font-bold uppercase tracking-wider rounded-lg transition-all bg-white text-emerald-600 shadow-sm">
        Daily
    </button>
    <button onclick="switchTab('weekly')" id="tab-weekly"
        class="tab-btn px-5 py-2 text-xs font-bold uppercase tracking-wider rounded-lg transition-all text-gray-500 hover:text-gray-700">
        Weekly
    </button>
    <button onclick="switchTab('monthly')" id="tab-monthly"
        class="tab-btn px-5 py-2 text-xs font-bold uppercase tracking-wider rounded-lg transition-all text-gray-500 hover:text-gray-700">
        Monthly
    </button>
</div>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- DAILY TAB                                                          -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="pane-daily" class="tab-pane space-y-5">

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">payments</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Today's Revenue</p>
                <p class="text-2xl font-extrabold text-white">₱<?= number_format($dailyTotal, 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">percent</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-amber-100 uppercase tracking-widest">Today's Tax</p>
                <p class="text-2xl font-extrabold text-white">₱<?= number_format((float) ($dailyTax ?? 0), 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">receipt_long</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Transactions</p>
                <p class="text-2xl font-extrabold text-white"><?= number_format($dailyTxns) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">inventory_2</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Items Sold</p>
                <p class="text-2xl font-extrabold text-white"><?= number_format($dailyItems) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">trending_up</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Today's Profit</p>
                <p id="dailyProfitValue" class="text-2xl font-extrabold text-white">₱<?= number_format((float) ($dailyProfit ?? 0), 2) ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 items-start">
        <!-- Daily Sales Trend (Line Graph) -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">show_chart</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Daily Sales Trend — <?= date('F d, Y', strtotime($today)) ?></h3>
            </div>
            <?php if (empty($dailyReportTransactions ?? [])): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">show_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No transaction trend available today</p>
            </div>
            <?php else: ?>
            <div class="p-5">
                <div class="h-72">
                    <canvas id="dailySalesChart"></canvas>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Payment Method Breakdown -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100 bg-gray-300">
                <span class="material-symbols-outlined text-emerald-500 text-lg">credit_card</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Payment Breakdown — <?= date('F d, Y', strtotime($today)) ?></h3>
            </div>
            <?php if (empty($dailyRows)): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">bar_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No sales recorded today</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Payment Method</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Transactions</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Items Sold</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Sales</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($dailyRows as $row): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full
                                    <?php
                                        $m = strtolower($row['payment_method'] ?? '');
                                        echo match($m) {
                                            'cash'          => 'bg-emerald-50 text-emerald-700',
                                            'card'          => 'bg-blue-50 text-blue-700',
                                            'gcash'         => 'bg-purple-50 text-purple-700',
                                            'maya'          => 'bg-green-50 text-green-700',
                                            'bank_transfer' => 'bg-amber-50 text-amber-700',
                                            default         => 'bg-gray-100 text-gray-600',
                                        };
                                    ?>">
                                    <?= esc(ucfirst(str_replace('_', ' ', $row['payment_method'] ?? 'N/A'))) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format($row['total_transactions']) ?></td>
                            <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format($row['total_items_sold']) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format($row['total_sales'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-gray-50 border-t border-gray-100">
                        <tr>
                            <td class="px-5 py-3 text-xs font-extrabold text-[#1a1a1a] uppercase tracking-widest bg-gray-200">Total</td>
                            <td class="px-5 py-3 text-center text-sm font-extrabold text-[#1a1a1a] bg-gray-200"><?= number_format($dailyTxns) ?></td>
                            <td class="px-5 py-3 text-center text-sm font-extrabold text-[#1a1a1a] bg-gray-200"><?= number_format($dailyItems) ?></td>
                            <td class="px-5 py-3 text-right text-sm font-extrabold text-emerald-600 bg-gray-200">₱<?= number_format($dailyTotal, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Daily Item + Sales Source Details -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
            <span class="material-symbols-outlined text-emerald-500 text-lg">inventory_2</span>
            <div>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Daily Sales Report</h3>
                <p class="text-xs text-gray-500">Date: <?= date('F d, Y', strtotime($today)) ?></p>
            </div>
        </div>
        <?php if (empty($dailySoldItems ?? [])): ?>
        <div class="py-14 text-center">
            <span class="material-symbols-outlined text-5xl text-gray-200">inventory</span>
            <p class="text-sm font-semibold text-gray-400 mt-3">No sold items recorded today</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto max-h-[28rem] overflow-y-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100 sticky top-0 z-10">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Transaction ID</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Product Name</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Quantity</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Selling Price</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Customer</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Type</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Profit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach (($dailySoldItems ?? []) as $item): ?>
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3.5 text-xs font-mono font-semibold text-gray-700"><?= esc($item['transaction_ref']) ?></td>
                        <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($item['product_name']) ?></td>
                        <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format((int) ($item['quantity'] ?? 0)) ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-semibold text-[#1a1a1a]">₱<?= number_format((float) ($item['unit_price'] ?? 0), 2) ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($item['subtotal'] ?? 0), 2) ?></td>
                        <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($item['customer_display'] ?? 'Walk-in Customer') ?></td>
                        <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($item['sale_source'] ?? 'Walk-in') ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($item['line_profit'] ?? 0), 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- WEEKLY TAB                                                         -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="pane-weekly" class="tab-pane hidden space-y-5">

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">payments</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Week Revenue</p>
                <p class="text-2xl font-extrabold text-white">₱<?= number_format($weeklyTotal, 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">percent</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-amber-100 uppercase tracking-widest">Week Tax</p>
                <p class="text-2xl font-extrabold text-white">₱<?= number_format((float) ($weeklyTax ?? 0), 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">receipt_long</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Transactions</p>
                <p class="text-2xl font-extrabold text-white"><?= number_format($weeklyTxns) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">inventory_2</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Items Sold</p>
                <p class="text-2xl font-extrabold text-white"><?= number_format($weeklyItems) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">trending_up</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Week Profit</p>
                <p id="weeklyProfitValue" class="text-2xl font-extrabold text-white">₱<?= number_format((float) ($weeklyProfit ?? 0), 2) ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 items-start">
        <!-- Weekly Sales Trend (Line Graph) -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">show_chart</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Weekly Sales Trend
                    <span class="text-gray-400 font-normal ml-1"><?= date('M d', strtotime($weekStart)) ?> – <?= date('M d, Y', strtotime($weekEnd)) ?></span>
                </h3>
            </div>
            <?php if (empty($weeklyRows)): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">show_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No trend data this week</p>
            </div>
            <?php else: ?>
            <div class="p-5">
                <div class="h-72">
                    <canvas id="weeklySalesTrendChart"></canvas>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Daily Breakdown Table -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">date_range</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Daily Breakdown
                    <span class="text-gray-400 font-normal ml-1"><?= date('M d', strtotime($weekStart)) ?> – <?= date('M d, Y', strtotime($weekEnd)) ?></span>
                </h3>
            </div>
            <?php if (empty($weeklyRows)): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">bar_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No sales this week</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Date</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Sales</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Total Items Sold</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($weeklyRows as $row): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= date('D, M d', strtotime($row['date'])) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format($row['total_sales'], 2) ?></td>
                            <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format($row['total_items_sold']) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($row['total_profit'] ?? 0), 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-gray-50 border-t border-gray-100">
                        <tr>
                            <td class="px-5 py-3 text-xs font-extrabold text-[#1a1a1a] uppercase tracking-widest">Total</td>
                            <td class="px-5 py-3 text-right text-sm font-extrabold text-emerald-600">₱<?= number_format($weeklyTotal, 2) ?></td>
                            <td class="px-5 py-3 text-center text-sm font-extrabold text-[#1a1a1a]"><?= number_format($weeklyItems) ?></td>
                            <td class="px-5 py-3 text-right text-sm font-extrabold text-sky-600">₱<?= number_format((float) ($weeklyProfit ?? 0), 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Weekly Summary -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">summarize</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Weekly Summary</h3>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Weekly Sales</span>
                    <span class="text-base font-extrabold text-emerald-600">₱<?= number_format($weeklyTotal, 2) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Items Sold</span>
                    <span class="text-base font-extrabold text-[#1a1a1a]"><?= number_format($weeklyItems) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Weekly Profit</span>
                    <span class="text-base font-extrabold text-sky-600">₱<?= number_format((float) ($weeklyProfit ?? 0), 2) ?></span>
                </div>

                <div class="pt-3 border-t border-gray-100 space-y-2">
                    <div class="text-xs text-gray-500 uppercase tracking-widest font-bold">Highlights</div>
                    <div class="text-sm text-[#1a1a1a]">
                        Highest Sales Day:
                        <span class="font-bold text-emerald-600">
                            <?= !empty($weeklyBestDay) ? date('M d, Y', strtotime($weeklyBestDay['date'])) . ' (₱' . number_format((float) $weeklyBestDay['total_sales'], 2) . ')' : 'N/A' ?>
                        </span>
                    </div>
                    <div class="text-sm text-[#1a1a1a]">
                        Top-selling Item:
                        <span class="font-bold text-emerald-600">
                            <?= !empty($weeklyBestProduct) ? esc($weeklyBestProduct['product_name']) . ' (' . number_format((int) $weeklyBestProduct['total_quantity']) . ')' : 'N/A' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Products (Weekly) -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">workspace_premium</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Top Selling Products (Weekly)</h3>
            </div>
            <?php if (empty($weeklyTopProducts ?? [])): ?>
            <div class="py-14 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">inventory_2</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No top product data this week</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Product Name</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Total Sold</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach (($weeklyTopProducts ?? []) as $product): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($product['product_name']) ?></td>
                            <td class="px-5 py-3.5 text-center text-sm font-bold text-[#1a1a1a]"><?= number_format((int) ($product['total_quantity'] ?? 0)) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($product['total_revenue'] ?? 0), 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Weekly Sales Source Details -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
            <span class="material-symbols-outlined text-emerald-500 text-lg">receipt_long</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Sales Source Details
                <span class="text-gray-400 font-normal ml-1"><?= date('M d', strtotime($weekStart)) ?> – <?= date('M d, Y', strtotime($weekEnd)) ?></span>
            </h3>
        </div>
        <?php if (empty($weeklyReportTransactions ?? [])): ?>
        <div class="py-14 text-center">
            <span class="material-symbols-outlined text-5xl text-gray-200">receipt</span>
            <p class="text-sm font-semibold text-gray-400 mt-3">No completed transactions this week</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto max-h-[26rem] overflow-y-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100 sticky top-0 z-10">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Date & Time</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Reference</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Source</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Customer</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Amount</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Profit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach (($weeklyReportTransactions ?? []) as $txn): ?>
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3.5 text-sm text-[#1a1a1a] font-medium"><?= date('M d, Y h:i A', strtotime($txn['transaction_date'])) ?></td>
                        <td class="px-5 py-3.5 text-xs font-mono font-semibold text-gray-700"><?= esc($txn['transaction_ref']) ?></td>
                        <td class="px-5 py-3.5">
                            <?php $source = $txn['sale_source'] ?? 'Walk-in'; ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $source === 'Reservation' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' ?>">
                                <?= esc($source) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]">
                            <?= esc($txn['customer_display'] ?? 'Walk-in Customer') ?>
                        </td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($txn['total_amount'] ?? 0), 2) ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($txn['total_profit'] ?? 0), 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- MONTHLY TAB                                                        -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="pane-monthly" class="tab-pane hidden space-y-5">

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">payments</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Total Revenue</p>
                <p class="text-2xl font-extrabold text-white">₱<?= number_format($monthlyTotal, 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">trending_up</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Total Profit</p>
                <p id="monthlyProfitValue" class="text-2xl font-extrabold text-white">₱<?= number_format((float) ($monthlyProfit ?? 0), 2) ?></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-sky-500 to-sky-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">percent</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-sky-100 uppercase tracking-widest">Profit Percentage</p>
                <p id="monthlyProfitPctValue" data-total="<?= (float) ($monthlyTotal ?? 0) ?>" class="text-2xl font-extrabold text-white">
                    <?= number_format(((float) ($monthlyTotal ?? 0)) > 0 ? (((float) ($monthlyProfit ?? 0) / (float) ($monthlyTotal ?? 0)) * 100) : 0, 2) ?>%
                </p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-white text-2xl">inventory_2</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Total Item Sold</p>
                <p class="text-2xl font-extrabold text-white"><?= number_format($monthlyItems) ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 items-start">
        <!-- Weekly Sales Comparison Chart -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">show_chart</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Weekly Sales Comparison — <?= $monthLabel ?></h3>
            </div>
            <?php if (empty($monthlyWeekRows ?? [])): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">show_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No weekly comparison data</p>
            </div>
            <?php else: ?>
            <div class="p-5">
                <div class="h-72">
                    <canvas id="monthlyWeeklyComparisonChart"></canvas>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Monthly Week Table -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden h-full">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">calendar_view_week</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Monthly Weekly Report — <?= $monthLabel ?></h3>
            </div>
            <?php if (empty($monthlyWeekRows ?? [])): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">table_chart</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No weekly data this month</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Week</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Sales</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Items Sold</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach (($monthlyWeekRows ?? []) as $weekRow): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($weekRow['label']) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($weekRow['total_sales'] ?? 0), 2) ?></td>
                            <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format((int) ($weekRow['total_items_sold'] ?? 0)) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($weekRow['total_profit'] ?? 0), 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-gray-50 border-t border-gray-100">
                        <tr>
                            <td class="px-5 py-3 text-xs font-extrabold text-[#1a1a1a] uppercase tracking-widest">Total</td>
                            <td class="px-5 py-3 text-right text-sm font-extrabold text-emerald-600">₱<?= number_format((float) ($monthlyTotal ?? 0), 2) ?></td>
                            <td class="px-5 py-3 text-center text-sm font-extrabold text-[#1a1a1a]"><?= number_format((int) ($monthlyItems ?? 0)) ?></td>
                            <td class="px-5 py-3 text-right text-sm font-extrabold text-sky-600">₱<?= number_format((float) ($monthlyProfit ?? 0), 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 items-start">
        <!-- Monthly Summary -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">summarize</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Monthly Summary</h3>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Sales</span>
                    <span class="text-base font-extrabold text-emerald-600">₱<?= number_format((float) ($monthlyTotal ?? 0), 2) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Items Sold</span>
                    <span class="text-base font-extrabold text-[#1a1a1a]"><?= number_format((int) ($monthlyItems ?? 0)) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 font-medium">Total Profit</span>
                    <span class="text-base font-extrabold text-sky-600">₱<?= number_format((float) ($monthlyProfit ?? 0), 2) ?></span>
                </div>

                <div class="pt-3 border-t border-gray-100 space-y-2">
                    <div class="text-xs text-gray-500 uppercase tracking-widest font-bold">Highlights</div>
                    <div class="text-sm text-[#1a1a1a]">
                        Pinaka kusog nga week:
                        <span class="font-bold text-emerald-600">
                            <?= !empty($monthlyBestWeek) ? esc($monthlyBestWeek['label']) . ' (₱' . number_format((float) $monthlyBestWeek['total_sales'], 2) . ')' : 'N/A' ?>
                        </span>
                    </div>
                    <div class="text-sm text-[#1a1a1a]">
                        Pinaka halin nga product:
                        <span class="font-bold text-emerald-600">
                            <?= !empty($monthlyBestProduct) ? esc($monthlyBestProduct['product_name']) . ' (' . number_format((int) $monthlyBestProduct['total_quantity']) . ')' : 'N/A' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Products (Monthly) -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
                <span class="material-symbols-outlined text-emerald-500 text-lg">workspace_premium</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Top Selling Products (Monthly)</h3>
            </div>
            <?php if (empty($monthlyTopProducts ?? [])): ?>
            <div class="py-16 text-center">
                <span class="material-symbols-outlined text-5xl text-gray-200">inventory_2</span>
                <p class="text-sm font-semibold text-gray-400 mt-3">No product data this month</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto max-h-80 overflow-y-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100 sticky top-0 z-10">
                        <tr>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Product Name</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Total Sold</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Revenue</th>
                            <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach (($monthlyTopProducts ?? []) as $product): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]"><?= esc($product['product_name']) ?></td>
                            <td class="px-5 py-3.5 text-center text-sm font-bold text-[#1a1a1a]"><?= number_format((int) ($product['total_quantity'] ?? 0)) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($product['total_revenue'] ?? 0), 2) ?></td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($product['total_profit'] ?? 0), 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cashier Performance -->
    <?php if (!empty($cashierPerformance)): ?>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-100">
            <span class="material-symbols-outlined text-emerald-500 text-lg">person</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Cashier Performance — <?= $monthLabel ?></h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Cashier</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Transactions</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Total Sales</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($cashierPerformance as $cashier): ?>
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-extrabold text-emerald-600"><?= strtoupper(substr($cashier['cashier_name'] ?? 'U', 0, 1)) ?></span>
                                </div>
                                <span class="text-sm font-semibold text-[#1a1a1a]"><?= esc($cashier['cashier_name'] ?? 'Unknown') ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]"><?= number_format($cashier['total_transactions']) ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format($cashier['total_sales'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Transaction Source Details -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-500 text-lg">receipt_long</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Sales Source Details — <?= $monthLabel ?></h3>
            </div>
            <div class="flex items-center gap-2">
                <label for="monthlySourceTypeFilter" class="text-xs font-semibold text-gray-600">Source Filter</label>
                <select id="monthlySourceTypeFilter" class="text-xs font-semibold border border-gray-200 rounded-lg px-2.5 py-1.5 bg-white text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-emerald-200">
                    <option value="all" selected>All</option>
                    <option value="walk-in">Walk-in</option>
                    <option value="reservation">Reservation</option>
                </select>
            </div>
        </div>

        <?php if (empty($reportTransactions ?? [])): ?>
        <div class="py-14 text-center">
            <span class="material-symbols-outlined text-5xl text-gray-200">receipt</span>
            <p class="text-sm font-semibold text-gray-400 mt-3">No completed transactions this month</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto max-h-[28rem] overflow-y-auto">
            <table id="monthlySourceDetailsTable" class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100 sticky top-0 z-10">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Date & Time</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Reference</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Source</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Customer</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Amount</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">Profit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach (($reportTransactions ?? []) as $txn): ?>
                    <?php $source = $txn['sale_source'] ?? 'Walk-in'; ?>
                    <tr class="hover:bg-gray-50/60 transition-colors" data-source="<?= strtolower($source === 'Reservation' ? 'reservation' : 'walk-in') ?>">
                        <td class="px-5 py-3.5 text-sm text-[#1a1a1a] font-medium">
                            <?= date('M d, Y h:i A', strtotime($txn['transaction_date'])) ?>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-mono font-semibold text-gray-700">
                            <?= esc($txn['transaction_ref']) ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $source === 'Reservation' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' ?>">
                                <?= esc($source) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-sm font-semibold text-[#1a1a1a]">
                            <?= esc($txn['customer_display'] ?? 'Walk-in Customer') ?>
                        </td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">₱<?= number_format((float) ($txn['total_amount'] ?? 0), 2) ?></td>
                        <td class="px-5 py-3.5 text-right text-sm font-bold text-sky-600">₱<?= number_format((float) ($txn['total_profit'] ?? 0), 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div id="monthlySourceDetailsEmpty" class="hidden py-10 text-center">
                <span class="material-symbols-outlined text-4xl text-gray-200">filter_alt_off</span>
                <p class="text-sm font-semibold text-gray-400 mt-2">No records for selected source</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    function formatPeso(value) {
        const num = Number(value || 0);
        return '₱' + num.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    let dailySalesChart = null;
    let weeklySalesTrendChart = null;
    let monthlyWeeklyComparisonChart = null;

    function renderDailySalesChart() {
        const canvas = document.getElementById('dailySalesChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const dailyTransactions = <?= json_encode($dailyReportTransactions ?? []) ?>;
        if (!Array.isArray(dailyTransactions) || !dailyTransactions.length) return;

        const sortedTransactions = [...dailyTransactions].sort((a, b) => {
            const timeA = new Date(a.transaction_date || '').getTime();
            const timeB = new Date(b.transaction_date || '').getTime();
            return timeA - timeB;
        });

        const labels = sortedTransactions.map((txn) => {
            const dt = txn.transaction_date ? new Date(txn.transaction_date.replace(' ', 'T')) : null;
            const timeLabel = dt && !Number.isNaN(dt.getTime())
                ? dt.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit' })
                : 'N/A';

            return timeLabel;
        });

        const data = sortedTransactions.map((txn) => Number(txn.total_amount || 0));

        if (dailySalesChart) {
            dailySalesChart.destroy();
        }

        dailySalesChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Sales',
                    data,
                    borderColor: '#10b981',
                    backgroundColor: '#10b9811f',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    tension: 0.35,
                    fill: true,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ₱' + Number(context.raw || 0).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                });
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            maxRotation: 45,
                            minRotation: 25,
                        },
                        grid: {
                            display: false,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            callback: function (value) {
                                return '₱' + Number(value).toLocaleString();
                            }
                        },
                        grid: {
                            color: '#eef2f7',
                        }
                    }
                }
            }
        });
    }

    function renderWeeklySalesTrendChart() {
        const canvas = document.getElementById('weeklySalesTrendChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const weeklyDataRows = <?= json_encode($weeklyRows ?? []) ?>;
        if (!Array.isArray(weeklyDataRows) || !weeklyDataRows.length) return;

        const labels = weeklyDataRows.map((row) => {
            const dt = row.date ? new Date(`${row.date}T00:00:00`) : null;
            return dt && !Number.isNaN(dt.getTime())
                ? dt.toLocaleDateString('en-PH', { weekday: 'short' })
                : 'N/A';
        });

        const data = weeklyDataRows.map((row) => Number(row.total_sales || 0));

        if (weeklySalesTrendChart) {
            weeklySalesTrendChart.destroy();
        }

        weeklySalesTrendChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Revenue',
                    data,
                    borderColor: '#10b981',
                    backgroundColor: '#10b9811f',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 5,
                    tension: 0.35,
                    fill: true,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ₱' + Number(context.raw || 0).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                });
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                        },
                        grid: {
                            display: false,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            callback: function (value) {
                                return '₱' + Number(value).toLocaleString();
                            }
                        },
                        grid: {
                            color: '#eef2f7',
                        }
                    }
                }
            }
        });
    }

    function renderMonthlyWeeklyComparisonChart() {
        const canvas = document.getElementById('monthlyWeeklyComparisonChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const monthWeekRows = <?= json_encode($monthlyWeekRows ?? []) ?>;
        if (!Array.isArray(monthWeekRows) || !monthWeekRows.length) return;

        const labels = monthWeekRows.map((row) => row.label || 'Week');
        const data = monthWeekRows.map((row) => Number(row.total_sales || 0));

        if (monthlyWeeklyComparisonChart) {
            monthlyWeeklyComparisonChart.destroy();
        }

        monthlyWeeklyComparisonChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Weekly Sales',
                    data,
                    borderColor: '#2563eb',
                    backgroundColor: '#2563eb1f',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 5,
                    tension: 0.35,
                    fill: true,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ₱' + Number(context.raw || 0).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                });
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                        },
                        grid: {
                            display: false,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748b',
                            font: { size: 11 },
                            callback: function (value) {
                                return '₱' + Number(value).toLocaleString();
                            }
                        },
                        grid: {
                            color: '#eef2f7',
                        }
                    }
                }
            }
        });
    }

    function initMonthlySourceTypeFilter() {
        const filter = document.getElementById('monthlySourceTypeFilter');
        const table = document.getElementById('monthlySourceDetailsTable');
        const emptyState = document.getElementById('monthlySourceDetailsEmpty');
        if (!filter || !table) return;

        const rows = Array.from(table.querySelectorAll('tbody tr'));

        const applyFilter = () => {
            const selected = String(filter.value || 'all');
            let visibleCount = 0;

            rows.forEach((row) => {
                const source = String(row.dataset.source || 'walk-in');
                const shouldShow = selected === 'all' || source === selected;

                row.classList.toggle('hidden', !shouldShow);
                if (shouldShow) visibleCount += 1;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        };

        filter.addEventListener('change', applyFilter);
        applyFilter();
    }

    async function refreshProfitSummary() {
        try {
            const resp = await fetch('<?= base_url('admin/reports/sales/profit-summary') ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!resp.ok) return;

            const data = await resp.json();
            if (data.status !== 'success' || !data.profits) return;

            const dailyEl = document.getElementById('dailyProfitValue');
            const weeklyEl = document.getElementById('weeklyProfitValue');
            const monthlyEl = document.getElementById('monthlyProfitValue');
            const monthlyPctEl = document.getElementById('monthlyProfitPctValue');

            if (dailyEl) dailyEl.textContent = formatPeso(data.profits.daily);
            if (weeklyEl) weeklyEl.textContent = formatPeso(data.profits.weekly);
            if (monthlyEl) monthlyEl.textContent = formatPeso(data.profits.monthly);
            if (monthlyPctEl) {
                const total = Number(monthlyPctEl.dataset.total || 0);
                const pct = total > 0 ? (Number(data.profits.monthly || 0) / total) * 100 : 0;
                monthlyPctEl.textContent = pct.toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                }) + '%';
            }
        } catch (e) {
            // Ignore refresh errors to keep report usable.
        }
    }

    function switchTab(tab) {
        // hide all panes
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
        // reset all tab buttons
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('bg-white', 'text-emerald-600', 'shadow-sm');
            b.classList.add('text-gray-500', 'hover:text-gray-700');
        });
        // show selected
        document.getElementById('pane-' + tab).classList.remove('hidden');
        const btn = document.getElementById('tab-' + tab);
        btn.classList.add('bg-white', 'text-emerald-600', 'shadow-sm');
        btn.classList.remove('text-gray-500', 'hover:text-gray-700');
    }

    renderDailySalesChart();
    renderWeeklySalesTrendChart();
    renderMonthlyWeeklyComparisonChart();
    initMonthlySourceTypeFilter();
    refreshProfitSummary();
    setInterval(refreshProfitSummary, 20000);
</script>
<?= $this->endSection() ?>