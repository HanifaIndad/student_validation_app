<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<?php
    $salesToday        = $salesToday        ?? 0;
    $todayProfit       = $todayProfit       ?? 0;
    $transactionsToday = $transactionsToday ?? 0;
    $itemsSoldToday    = $itemsSoldToday    ?? 0;
    $avgTransaction    = $avgTransaction    ?? 0;
    $lowStockCount     = $lowStockCount     ?? 0;
    $outOfStockCount   = $outOfStockCount   ?? 0;
    $pendingReservationCount = $pendingReservationCount ?? 0;
    $recentTransactions= $recentTransactions?? [];
?>

<!-- ── Page Header ─────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">
            Good <?= date('H') < 12 ? 'morning' : (date('H') < 18 ? 'afternoon' : 'evening') ?>,
            <?= esc(session()->get('first_name')) ?>! 👋
        </h1>
        <p class="text-sm text-gray-800 mt-0.5"><?= date('l, F j, Y') ?> &mdash; Here's your activity for today.</p>
    </div>
    <div class="flex items-center gap-2">
        <div id="liveClock" class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-mono text-gray-600 shadow-sm"></div>
        <a href="<?= base_url('cashier/pos') ?>"
           class="flex items-center gap-1.5 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold uppercase rounded-lg transition-colors shadow-sm">
            <span class="material-symbols-outlined text-sm">point_of_sale</span> Start POS
        </a>
    </div>
</div>

<!-- ── KPI Cards ────────────────────────────────────────────────── -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">

    <!-- Today's Sales -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Today's Sales</p>
        <p class="text-3xl font-extrabold leading-none">₱<?= number_format($salesToday, 2) ?></p>
        <div class="flex items-center gap-1 mt-2">
            <span class="material-symbols-outlined text-white/60 text-base">receipt_long</span>
            <p class="text-emerald-100 text-xs"><?= $transactionsToday ?> transaction<?= $transactionsToday !== 1 ? 's' : '' ?> today</p>
        </div>
    </div>

    <!-- Today's Profit -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Today's Profit</p>
        <p class="text-3xl font-extrabold leading-none">₱<?= number_format($todayProfit, 2) ?></p>
        <div class="flex items-center gap-1 mt-2">
            <span class="material-symbols-outlined text-white/60 text-base">trending_up</span>
            <p class="text-emerald-100 text-xs">net margin for today</p>
        </div>
    </div>

    <!-- Avg Transaction -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Avg. Sale</p>
        <p class="text-3xl font-extrabold leading-none">₱<?= number_format($avgTransaction, 2) ?></p>
        <div class="flex items-center gap-1 mt-2">
            <span class="material-symbols-outlined text-white/60 text-base">calculate</span>
            <p class="text-emerald-100 text-xs">per transaction</p>
        </div>
    </div>

    <!-- Items Sold -->
    <div class="bg-emerald-500 rounded-xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Items Sold</p>
        <p class="text-3xl font-extrabold leading-none"><?= number_format($itemsSoldToday) ?></p>
        <div class="flex items-center gap-1 mt-2">
            <span class="material-symbols-outlined text-white/60 text-base">inventory_2</span>
            <p class="text-emerald-100 text-xs">units sold today</p>
        </div>
    </div>
</div>

<!-- ── KPI Row: Profit and Pending Reservations ─────────────────── -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    <!-- Stock Alerts -->
    <a href="<?= base_url('cashier/inventory') ?>" class="bg-emerald-500 hover:bg-emerald-600 rounded-xl p-5 text-white shadow-sm relative overflow-hidden transition-colors block">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Stock Alerts</p>
        <p class="text-3xl font-extrabold leading-none"><?= $lowStockCount + $outOfStockCount ?></p>
        <div class="flex items-center gap-2 mt-2 flex-wrap">
            <?php if ($outOfStockCount > 0): ?>
            <span class="bg-red-300 text-red-900 text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $outOfStockCount ?> out</span>
            <?php endif; ?>
            <?php if ($lowStockCount > 0): ?>
            <span class="bg-amber-300 text-amber-900 text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $lowStockCount ?> low</span>
            <?php endif; ?>
            <?php if ($lowStockCount === 0 && $outOfStockCount === 0): ?>
            <span class="bg-white/20 text-emerald-100 text-[10px] font-bold px-2 py-0.5 rounded-full">All good</span>
            <?php endif; ?>
        </div>
    </a>

    <a href="<?= base_url('cashier/reservations?status=pending') ?>" class="bg-emerald-500 hover:bg-emerald-600 rounded-xl p-5 text-white shadow-sm relative overflow-hidden transition-colors block">
        <div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -right-2 -bottom-6 w-16 h-16 rounded-full bg-white/10"></div>
        <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest mb-1">Pending Reservations</p>
        <p class="text-3xl font-extrabold leading-none"><?= number_format($pendingReservationCount) ?></p>
        <div class="flex items-center gap-1 mt-2">
            <span class="material-symbols-outlined text-white/70 text-base">pending_actions</span>
            <p class="text-emerald-100 text-xs">awaiting cashier action</p>
        </div>
    </a>
</div>

<!-- ── Main Grid ────────────────────────────────────────────────── -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    <!-- Recent Transactions (2/3) -->
    <div class="lg:col-span-2 bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 bg-gray-200">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-400 text-lg">receipt_long</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Today's Transactions</h3>
            </div>
            <div class="flex items-center gap-3">
                <?php if (!empty($recentTransactions)): ?>
                <span class="text-[11px] text-gray-400">Showing <?= count($recentTransactions) ?> today</span>
                <?php endif; ?>
                <a href="<?= base_url('cashier/transactions-history') ?>" class="text-xs text-emerald-600 font-semibold hover:underline">View all →</a>
            </div>
        </div>

        <?php if (empty($recentTransactions)): ?>
        <div class="flex flex-col items-center justify-center py-14 text-gray-300 gap-2">
            <span class="material-symbols-outlined text-5xl">receipt_long</span>
            <p class="text-sm text-gray-400 font-medium">No transactions yet today</p>
            <p class="text-xs text-gray-400">Start the POS to record a sale</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Reference</th>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Method</th>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Amount</th>
                        <th class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($recentTransactions as $tx): ?>
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-5 py-3.5 font-semibold text-[#1a1a1a] font-mono text-xs"><?= esc($tx['transaction_ref']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500 text-xs"><?= date('h:i A', strtotime($tx['transaction_date'])) ?></td>
                        <td class="px-5 py-3.5 text-gray-700 text-xs"><?= number_format($tx['total_items'] ?? 0) ?> unit<?= ($tx['total_items'] ?? 0) != 1 ? 's' : '' ?></td>
                        <td class="px-5 py-3.5">
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                <?= esc(str_replace('_', ' ', $tx['payment_method'] ?? '–')) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-extrabold text-[#1a1a1a]">₱<?= number_format($tx['total_amount'], 2) ?></td>
                        <td class="px-5 py-3.5 text-center">
                            <?php if ($tx['status'] === 'completed'): ?>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                                <span class="material-symbols-outlined text-[10px]">check_circle</span> Done
                            </span>
                            <?php elseif ($tx['status'] === 'voided'): ?>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-red-50 text-red-600">
                                <span class="material-symbols-outlined text-[10px]">cancel</span> Voided
                            </span>
                            <?php else: ?>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-gray-100 text-gray-500"><?= esc($tx['status']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Footer totals -->
        <div class="flex items-center justify-between px-5 py-3 border-t border-gray-50 bg-gray-200">
            <span class="text-xs text-gray-600"><?= count($recentTransactions) ?> transaction<?= count($recentTransactions) !== 1 ? 's' : '' ?> today</span>
            <span class="text-sm font-extrabold text-[#1a1a1a]">Total: ₱<?= number_format($salesToday, 2) ?></span>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right column (1/3) -->
    <div class="flex flex-col gap-4">

        <!-- Quick Actions -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                <span class="material-symbols-outlined text-gray-400 text-lg">bolt</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Quick Actions</h3>
            </div>
            <div class="p-4 grid grid-cols-2 gap-3">
                <a href="<?= base_url('cashier/pos') ?>"
                   class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-2xl">point_of_sale</span>
                    <span class="text-[11px] font-bold uppercase tracking-wide text-center leading-tight">Start POS</span>
                </a>
                <a href="<?= base_url('cashier/items') ?>"
                   class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined text-2xl text-emerald-500">inventory_2</span>
                    <span class="text-[11px] font-bold uppercase tracking-wide text-center leading-tight">Products</span>
                </a>
                <a href="<?= base_url('cashier/inventory') ?>"
                   class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined text-2xl text-blue-500">warehouse</span>
                    <span class="text-[11px] font-bold uppercase tracking-wide text-center leading-tight">Inventory</span>
                </a>
                <a href="<?= base_url('cashier/transactions-history') ?>"
                   class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined text-2xl text-violet-500">history</span>
                    <span class="text-[11px] font-bold uppercase tracking-wide text-center leading-tight">History</span>
                </a>
                <a href="<?= base_url('cashier/sensors') ?>"
                   class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined text-2xl text-cyan-500">scale</span>
                    <span class="text-[11px] font-bold uppercase tracking-wide text-center leading-tight">Sensors</span>
                </a>
            </div>
        </div>

        <!-- Performance Summary -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                <span class="material-symbols-outlined text-gray-400 text-lg">insights</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Today's Summary</h3>
            </div>
            <div class="px-5 py-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">Total Revenue</span>
                    <span class="text-sm font-extrabold text-emerald-600">₱<?= number_format($salesToday, 2) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">Transactions</span>
                    <span class="text-sm font-bold text-[#1a1a1a]"><?= $transactionsToday ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">Units Sold</span>
                    <span class="text-sm font-bold text-[#1a1a1a]"><?= $itemsSoldToday ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 font-medium">Avg. Sale Value</span>
                    <span class="text-sm font-bold text-[#1a1a1a]">₱<?= number_format($avgTransaction, 2) ?></span>
                </div>
                <div class="pt-1 border-t border-gray-50">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 font-medium">Low Stock Items</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= $lowStockCount > 0 ? 'bg-amber-50 text-amber-700' : 'bg-gray-100 text-gray-500' ?>"><?= $lowStockCount ?></span>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 font-medium">Out of Stock</span>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full <?= $outOfStockCount > 0 ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-500' ?>"><?= $outOfStockCount ?></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    (function () {
        function updateClock() {
            const el = document.getElementById('liveClock');
            if (!el) return;
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            let h = now.getHours(), ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            el.textContent = `${pad(h)}:${pad(now.getMinutes())}:${pad(now.getSeconds())} ${ampm}`;
        }
        updateClock();
        setInterval(updateClock, 1000);
    })();
</script>
<?= $this->endSection() ?>