<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Sales Report</h1>
        <p class="text-sm text-gray-500 mt-1">Daily, weekly, and monthly cashier sales summary</p>
    </div>
    <div class="text-xs text-gray-400"><?= date('F d, Y') ?></div>
</div>

<div class="bg-gray-100 rounded-xl p-1 w-fit mb-5">
    <button type="button" id="tab-daily" class="px-4 py-2 text-xs font-bold uppercase tracking-wider rounded-lg bg-white text-emerald-600 shadow-sm" onclick="switchTab('daily')">Daily</button>
    <button type="button" id="tab-weekly" class="px-4 py-2 text-xs font-bold uppercase tracking-wider rounded-lg text-gray-500 hover:text-gray-700" onclick="switchTab('weekly')">Weekly</button>
    <button type="button" id="tab-monthly" class="px-4 py-2 text-xs font-bold uppercase tracking-wider rounded-lg text-gray-500 hover:text-gray-700" onclick="switchTab('monthly')">Monthly</button>
</div>

<?php
    $renderPane = static function (string $title, string $range, float $total, float $tax, float $profit, int $txns, int $items, array $rows, array $soldItems, ?float $averageDailySales = null, ?array $chart = null, ?array $bestSeller = null, bool $showPaymentMethod = false): void {
        $gridClasses = $averageDailySales === null ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3';
?>
    <div class="space-y-4">
        <div class="<?= esc($gridClasses) ?>">
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Total Sales</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">₱<?= number_format($total, 2) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($range) ?></p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Tax (12%)</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">₱<?= number_format($tax, 2) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($title) ?></p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Profit</p>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1">₱<?= number_format($profit, 2) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($title) ?></p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Transactions</p>
                <p class="text-2xl font-extrabold text-[#1a1a1a] mt-1"><?= number_format($txns) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($title) ?></p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Items Sold</p>
                <p class="text-2xl font-extrabold text-[#1a1a1a] mt-1"><?= number_format($items) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= esc($title) ?></p>
            </div>
            <?php if ($averageDailySales !== null): ?>
                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Avg. Daily Sales</p>
                    <p class="text-2xl font-extrabold text-sky-600 mt-1">₱<?= number_format($averageDailySales, 2) ?></p>
                    <p class="text-xs text-gray-400 mt-1">Weekly average per day</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($title === 'Weekly' && !empty($chart['labels']) && !empty($chart['data'])): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#1a1a1a]"><?= esc($title) ?> Sales Graph</h3>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">₱ sales per day</span>
                    </div>
                    <div class="p-4">
                        <div class="relative h-72">
                            <canvas id="weeklySalesChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#1a1a1a]"><?= esc($title) ?> Transactions Graph</h3>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Transactions per day</span>
                    </div>
                    <div class="p-4">
                        <div class="relative h-72">
                            <canvas id="weeklyTransactionsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($title === 'Monthly' && (!empty($chart['labels']) || !empty($bestSeller))): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#1a1a1a]"><?= esc($title) ?> Sales Graph</h3>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">₱ sales per day</span>
                    </div>
                    <div class="p-4">
                        <div class="relative h-72">
                            <canvas id="monthlySalesChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                    <?php if (!empty($bestSeller)): ?>
                        <?php $bestSellerImage = !empty($bestSeller['item_image']) ? base_url('uploads/products/' . esc((string) $bestSeller['item_image'])) : 'https://placehold.co/80x80/e5e7eb/9ca3af?text=No+Image'; ?>
                        <div class="flex items-start gap-3">
                            <img
                                src="<?= $bestSellerImage ?>"
                                alt="<?= esc((string) ($bestSeller['product_name'] ?? 'Top Selling Product')) ?>"
                                class="w-16 h-16 rounded-lg object-cover border border-emerald-200 bg-white"
                            >
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">Top Selling Product</p>
                                <p class="text-lg font-extrabold text-emerald-800 mt-1"><?= esc((string) ($bestSeller['product_name'] ?? 'Unknown Product')) ?></p>
                                <p class="text-sm text-emerald-700 mt-1">
                                    Qty Sold: <span class="font-bold"><?= number_format((float) ($bestSeller['total_quantity'] ?? 0)) ?></span>
                                    &middot;
                                    Revenue: <span class="font-bold">₱<?= number_format((float) ($bestSeller['total_revenue'] ?? 0), 2) ?></span>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">Top Selling Product</p>
                        <p class="text-sm text-emerald-700 mt-2">No top selling product data for this month.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-100">
                <h3 class="text-sm font-bold text-[#1a1a1a]"><?= esc($title) ?> Breakdown</h3>
            </div>

            <?php if ($title === 'Weekly' && !empty($soldItems)): ?>
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/60">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="weeklyBreakdownSearch" class="block text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-1">Search</label>
                            <input
                                type="text"
                                id="weeklyBreakdownSearch"
                                placeholder="Search product, customer, day, or time"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400"
                            >
                        </div>
                        <div>
                            <label for="weeklyBreakdownSource" class="block text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-1">Source</label>
                            <select
                                id="weeklyBreakdownSource"
                                class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-400"
                            >
                                <option value="">All Sources</option>
                                <option value="Walk-in">Walk-in</option>
                                <option value="Reservation">Reservation</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($soldItems)): ?>
                <div class="py-10 text-center text-gray-400 text-sm">No sold products found.</div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left"<?= $title === 'Weekly' ? ' id="weeklyBreakdownTable"' : '' ?>>
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Day</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Time</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Source</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Customer</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Product</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600">Serial Number(s)</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600 text-center">Quantity Sold</th>
                                <th class="px-4 py-3 text-[10px] font-bold uppercase tracking-widest text-gray-600 text-right">Sales</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($soldItems as $item): ?>
                                <?php
                                    $rowDay = date('M d, Y', strtotime((string) ($item['transaction_date'] ?? 'now')));
                                    $rowTime = date('g:i A', strtotime((string) ($item['transaction_date'] ?? 'now')));
                                    $rowSource = (string) ($item['sale_source'] ?? 'Walk-in');
                                    $rowCustomer = (string) (strcasecmp($rowSource, 'Reservation') === 0 ? ($item['customer_display'] ?? 'Reserved Customer') : 'Walk-in Customer');
                                    $rowProduct = (string) ($item['product_name'] ?? 'Unknown Product');
                                    $serialDisplay = trim((string) ($item['serial_display'] ?? '—'));
                                    if ($serialDisplay === '') {
                                        $serialDisplay = '—';
                                    }
                                ?>
                                <tr class="hover:bg-gray-50/60">
                                    <td class="px-4 py-3 text-sm text-[#1a1a1a]"><?= esc($rowDay) ?></td>
                                    <td class="px-4 py-3 text-sm text-[#1a1a1a]"><?= esc($rowTime) ?></td>
                                    <td class="px-4 py-3 text-sm text-[#1a1a1a]"><?= esc($rowSource) ?></td>
                                    <td class="px-4 py-3 text-sm text-[#1a1a1a]">
                                        <?= esc($rowCustomer) ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-[#1a1a1a]"><?= esc($rowProduct) ?></td>
                                    <td class="px-4 py-3 text-xs text-[#1a1a1a] max-w-[260px] break-words" title="<?= esc($serialDisplay) ?>"><?= esc($serialDisplay) ?></td>
                                    <td class="px-4 py-3 text-sm text-center text-[#1a1a1a]"><?= number_format((float) ($item['quantity'] ?? 0)) ?></td>
                                    <td class="px-4 py-3 text-sm text-right font-bold text-emerald-600">₱<?= number_format((float) ($item['subtotal'] ?? 0), 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php
    };
?>

<div id="pane-daily" class="tab-pane">
    <?php $renderPane('Daily', date('F d, Y', strtotime($today)), (float) $dailyTotal, (float) $dailyTax, (float) $dailyProfit, (int) $dailyTxns, (int) $dailyItems, $dailyRows, $dailySoldItems, null, null, null, true); ?>
</div>

<div id="pane-weekly" class="tab-pane hidden">
    <?php $renderPane('Weekly', date('M d', strtotime($weekStart)) . ' - ' . date('M d, Y', strtotime($weekEnd)), (float) $weeklyTotal, (float) $weeklyTax, (float) $weeklyProfit, (int) $weeklyTxns, (int) $weeklyItems, $weeklyRows, $weeklySoldItems, (float) $weeklyAverageDailySales, ['labels' => $weeklyChartLabels, 'data' => $weeklyChartData], null, false); ?>
</div>

<div id="pane-monthly" class="tab-pane hidden">
    <?php $renderPane('Monthly', $monthLabel, (float) $monthlyTotal, (float) $monthlyTax, (float) $monthlyProfit, (int) $monthlyTxns, (int) $monthlyItems, $monthlyRows, $monthlySoldItems, null, ['labels' => $monthlyChartLabels, 'data' => $monthlyChartData], $monthlyBestSeller, false); ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    function switchTab(tab) {
        ['daily', 'weekly', 'monthly'].forEach((name) => {
            const pane = document.getElementById('pane-' + name);
            const btn = document.getElementById('tab-' + name);
            const active = name === tab;

            if (pane) pane.classList.toggle('hidden', !active);
            if (btn) {
                btn.classList.toggle('bg-white', active);
                btn.classList.toggle('text-emerald-600', active);
                btn.classList.toggle('shadow-sm', active);
                btn.classList.toggle('text-gray-500', !active);
            }
        });
    }

    function initWeeklyBreakdownFilter() {
        const table = document.getElementById('weeklyBreakdownTable');
        const searchInput = document.getElementById('weeklyBreakdownSearch');
        const sourceSelect = document.getElementById('weeklyBreakdownSource');
        if (!table || !searchInput || !sourceSelect) return;

        const rows = Array.from(table.querySelectorAll('tbody tr'));

        const applyWeeklyFilter = () => {
            const searchValue = (searchInput.value || '').trim().toLowerCase();
            const sourceValue = sourceSelect.value;

            rows.forEach((row) => {
                const cells = row.querySelectorAll('td');
                const dayText = (cells[0]?.textContent || '').toLowerCase();
                const timeText = (cells[1]?.textContent || '').toLowerCase();
                const sourceText = (cells[2]?.textContent || '').trim();
                const customerText = (cells[3]?.textContent || '').toLowerCase();
                const productText = (cells[4]?.textContent || '').toLowerCase();

                const sourceMatch = sourceValue === '' || sourceText === sourceValue;
                const searchMatch =
                    searchValue === '' ||
                    dayText.includes(searchValue) ||
                    timeText.includes(searchValue) ||
                    customerText.includes(searchValue) ||
                    productText.includes(searchValue) ||
                    sourceText.toLowerCase().includes(searchValue);

                row.classList.toggle('hidden', !(sourceMatch && searchMatch));
            });
        };

        searchInput.addEventListener('input', applyWeeklyFilter);
        sourceSelect.addEventListener('change', applyWeeklyFilter);
    }

    let weeklySalesChart = null;
    let weeklyTransactionsChart = null;
    let monthlySalesChart = null;

    function renderWeeklyChart(labels, data) {
        const canvas = document.getElementById('weeklySalesChart');
        if (!canvas) return;

        if (weeklySalesChart) {
            weeklySalesChart.destroy();
        }

        weeklySalesChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales',
                    data: data,
                    borderColor: '#10b981',
                    backgroundColor: '#10b98118',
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
                                return ' ₱' + Number(context.raw || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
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

    function renderWeeklyTransactionsChart(labels, data) {
        const canvas = document.getElementById('weeklyTransactionsChart');
        if (!canvas) return;

        if (weeklyTransactionsChart) {
            weeklyTransactionsChart.destroy();
        }

        const palette = ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#14b8a6', '#f97316'];
        const segmentColors = labels.map((_, idx) => palette[idx % palette.length]);

        weeklyTransactionsChart = new Chart(canvas, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Transactions',
                    data: data,
                    backgroundColor: segmentColors,
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            color: '#475569',
                            boxWidth: 12,
                            boxHeight: 12,
                            font: { size: 11 },
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ' + Number(context.raw || 0).toLocaleString() + ' transactions';
                            }
                        }
                    }
                }
            }
        });
    }

    function renderMonthlyChart(labels, data) {
        const canvas = document.getElementById('monthlySalesChart');
        if (!canvas) return;

        if (monthlySalesChart) {
            monthlySalesChart.destroy();
        }

        monthlySalesChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Sales',
                    data: data,
                    borderColor: '#2563eb',
                    backgroundColor: '#2563eb18',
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
                                return ' ₱' + Number(context.raw || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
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

    document.addEventListener('DOMContentLoaded', function () {
        const weeklyLabels = <?= json_encode($weeklyChartLabels) ?>;
        const weeklyData = <?= json_encode($weeklyChartData) ?>;
        const weeklyTransactionData = <?= json_encode($weeklyTransactionChartData) ?>;
        const monthlyLabels = <?= json_encode($monthlyChartLabels) ?>;
        const monthlyData = <?= json_encode($monthlyChartData) ?>;
        initWeeklyBreakdownFilter();
        if (weeklyLabels.length && weeklyData.length) {
            renderWeeklyChart(weeklyLabels, weeklyData);
        }
        if (weeklyLabels.length && weeklyTransactionData.length) {
            renderWeeklyTransactionsChart(weeklyLabels, weeklyTransactionData);
        }
        if (monthlyLabels.length && monthlyData.length) {
            renderMonthlyChart(monthlyLabels, monthlyData);
        }
    });
</script>
<?= $this->endSection() ?>
