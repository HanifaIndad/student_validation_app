<?= $this->extend('layouts/app_main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/cashier-transaction-history.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $damageReports = $damageReports ?? []; ?>

<!-- ── Page heading ── -->
<div class="flex flex-col gap-1 mb-6">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1a1a1a] tracking-tight uppercase">
        Transaction
    </h1>
    <p class="text-gray-400 text-sm sm:text-base">
        Browse and review completed transactions at
        <span class="text-[#1a1a1a] font-semibold">Bisdak Vape Shop</span>.
    </p>
</div>

<!-- ── Tab Navigation ── -->
<div class="flex items-center gap-1 border-b border-gray-200 mb-6">
    <button id="tab-transactions" onclick="switchTab('transactions')" class="tab-btn-transactions px-4 py-3 text-sm font-medium text-emerald-600 border-b-2 border-emerald-500 transition-colors">
        <span class="material-symbols-outlined inline text-base align-middle mr-1">receipt_long</span>Transactions
    </button>
    <button id="tab-damage" onclick="switchTab('damage')" class="tab-btn-damage px-4 py-3 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors">
        <span class="material-symbols-outlined inline text-base align-middle mr-1">report_problem</span>Damage Reports
    </button>
</div>

<script>
    function switchTab(tab) {
        // Get all elements with defensive checks
        const paneTransactions = document.getElementById('pane-transactions');
        const paneDamage = document.getElementById('pane-damage');
        const tabTransactionsBtn = document.getElementById('tab-transactions');
        const tabDamageBtn = document.getElementById('tab-damage');

        // Exit if elements don't exist
        if (!paneTransactions || !paneDamage || !tabTransactionsBtn || !tabDamageBtn) {
            console.error('Tab elements not found in DOM');
            return;
        }

        // Hide all panes
        paneTransactions.classList.add('hidden');
        paneDamage.classList.add('hidden');

        // Reset all tab buttons
        tabTransactionsBtn.classList.remove('text-emerald-600', 'border-emerald-500');
        tabTransactionsBtn.classList.add('text-gray-500', 'border-transparent');
        tabDamageBtn.classList.remove('text-emerald-600', 'border-emerald-500');
        tabDamageBtn.classList.add('text-gray-500', 'border-transparent');

        // Show selected tab and highlight button
        if (tab === 'transactions') {
            paneTransactions.classList.remove('hidden');
            tabTransactionsBtn.classList.remove('text-gray-500', 'border-transparent');
            tabTransactionsBtn.classList.add('text-emerald-600', 'border-emerald-500');
        } else if (tab === 'damage') {
            paneDamage.classList.remove('hidden');
            tabDamageBtn.classList.remove('text-gray-500', 'border-transparent');
            tabDamageBtn.classList.add('text-emerald-600', 'border-emerald-500');
        }
    }
</script>

<!-- ════════════════════════════════
     TRANSACTIONS TAB
════════════════════════════════ -->
<div id="pane-transactions" class="tab-pane">
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

    <!-- ── Header / Search ── -->
    <div class="p-4 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3 flex-wrap">
            <span class="material-symbols-outlined text-emerald-500 text-2xl">receipt_long</span>
            <span class="text-base sm:text-lg font-semibold text-[#1a1a1a]">Recent Transactions</span>
            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">
                <?= number_format($total) ?> record<?= $total !== 1 ? 's' : '' ?>
            </span>
        </div>

        <form method="get" id="searchForm" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full">
            <div class="relative flex-1 sm:flex-none">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-base pointer-events-none">search</span>
                <input type="text" name="search" id="searchInput" value="<?= esc($search) ?>"
                    placeholder="Search ref, name…"
                    class="w-full sm:w-56 bg-white border border-gray-200 text-[#1a1a1a] pl-9 pr-4 py-2 rounded-lg
                           focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 text-sm placeholder:text-gray-400"
                    autocomplete="off" />
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <input type="date" name="from_date" value="<?= esc($fromDate ?? '') ?>"
                    class="px-3 py-2 text-sm border border-gray-200 bg-white rounded-lg focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30"
                    title="Filter from date" />
                <span class="text-gray-300">—</span>
                <input type="date" name="to_date" value="<?= esc($toDate ?? '') ?>"
                    class="px-3 py-2 text-sm border border-gray-200 bg-white rounded-lg focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30"
                    title="Filter to date" />
                <?php if (!empty($search) || !empty($fromDate) || !empty($toDate)): ?>
                    <a href="?" class="text-gray-400 hover:text-[#1a1a1a] text-xs transition-colors whitespace-nowrap px-2 py-2">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- ════════════════════════════════
         DESKTOP TABLE (md and up)
    ════════════════════════════════ -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm text-gray-800" style="min-width:900px">
            <thead class="bg-gray-50">
                <tr>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest whitespace-nowrap">
                        Reference</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest whitespace-nowrap">
                        Date</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">
                        Cashier</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">
                        Items</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">
                        Payment</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">
                        Method</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">
                        Status</th>
                    <th
                        class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest whitespace-nowrap">
                        Actions</th>
                </tr>
            </thead>
            <tbody id="transactionBody">
                <?php if (!empty($transactions)): ?>
                    <?php foreach ($transactions as $trx): ?>
                        <?php
                        $canReturn = (($trx['status'] ?? 'completed') === 'completed');
                        $status = $trx['status'] ?? 'completed';
                        $statusClass = match ($status) {
                            'voided' => 'text-red-500',
                            'pending' => 'text-amber-500',
                            default => 'text-emerald-600',
                        };
                        ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-all">
                            <td class="px-4 lg:px-6 py-4 font-mono text-xs whitespace-nowrap">
                                <?= esc($trx['transaction_ref'] ?? '-') ?>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-xs">
                                <?= esc(date('M d, Y', strtotime($trx['transaction_date'] ?? $trx['created_at'] ?? ''))) ?>
                            </td>
                            <td class="px-4 lg:px-6 py-4 text-xs"><?= esc($trx['cashier_name'] ?? '-') ?></td>
                            <td class="px-4 lg:px-6 py-4 text-center"><?= esc($trx['total_items'] ?? 0) ?></td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                ₱<?= number_format($trx['payment_amount'] ?? 0, 2) ?>
                            </td>
                            <td class="px-4 lg:px-6 py-4">
                                <span
                                    class="uppercase text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                    <?= esc($trx['payment_method'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="px-4 lg:px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-semibold capitalize <?= $statusClass ?>">
                                        <?= esc($status) ?>
                                    </span>
                                    <?php if ($status === 'voided'): ?>
                                        <?php if (!empty($trx['voided_by_name'])): ?>
                                            <span class="text-xs text-gray-400">By: <?= esc($trx['voided_by_name']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($trx['voided_at'])): ?>
                                            <span class="text-xs text-gray-400">At: <?= esc(date('M d, Y', strtotime($trx['voided_at']))) ?></span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <button onclick="openReceipt(<?= (int) $trx['transaction_id'] ?>)" title="View Receipt"
                                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1">
                                        <span class="material-symbols-outlined text-base">visibility</span>
                                    </button>
                                    <?php if ($canReturn): ?>
                                        <button onclick="openDamagedReturnModal(<?= (int) $trx['transaction_id'] ?>)"
                                            title="Damaged Product Return"
                                            class="bg-amber-50 hover:bg-amber-100 text-amber-600 px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1 border border-amber-200">
                                            <span class="material-symbols-outlined text-base">assignment_return</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class="border-b border-gray-100">
                        <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                            <span class="material-symbols-outlined text-4xl block mb-3 opacity-40">receipt_long</span>
                            <?= !empty($search) ? 'No transactions match your search.' : 'No transactions found.' ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ════════════════════════════════
         MOBILE CARDS (below md)
    ════════════════════════════════ -->
    <div class="md:hidden divide-y divide-gray-100">
        <?php if (!empty($transactions)): ?>
            <?php foreach ($transactions as $trx): ?>
                <?php
                $canReturn = (($trx['status'] ?? 'completed') === 'completed');
                $status = $trx['status'] ?? 'completed';
                $statusClass = match ($status) {
                    'voided' => 'text-red-500 bg-red-50 border-red-200',
                    'pending' => 'text-amber-600 bg-amber-50 border-amber-200',
                    default => 'text-emerald-600 bg-emerald-50 border-emerald-200',
                };
                ?>
                <div class="tx-card p-4 space-y-3 hover:bg-gray-50 transition-all">

                    <!-- Top row: ref + status -->
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-mono text-xs text-emerald-600 font-semibold">
                                <?= esc($trx['transaction_ref'] ?? '-') ?>
                            </p>
                            <p class="text-gray-500 text-xs mt-0.5">
                                <?= esc(date('M d, Y', strtotime($trx['transaction_date'] ?? $trx['created_at'] ?? ''))) ?>
                            </p>
                        </div>
                        <span class="text-xs font-semibold capitalize px-2 py-0.5 rounded-full border <?= $statusClass ?>">
                            <?= esc($status) ?>
                        </span>
                    </div>

                    <?php if ($status === 'voided'): ?>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-400">
                            <?php if (!empty($trx['voided_by_name'])): ?>
                                <span>Voided by: <span class="text-gray-600 font-medium"><?= esc($trx['voided_by_name']) ?></span></span>
                            <?php endif; ?>
                            <?php if (!empty($trx['voided_at'])): ?>
                                <span>Voided at: <span class="text-gray-600 font-medium"><?= esc(date('M d, Y', strtotime($trx['voided_at']))) ?></span></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Payment amount -->
                    <div class="flex items-center gap-1.5 text-sm">
                        <span class="text-gray-400 text-xs">Paid:</span>
                        <span class="text-[#1a1a1a] font-semibold">₱<?= number_format($trx['payment_amount'] ?? 0, 2) ?></span>
                    </div>

                    <!-- Bottom row: meta + actions -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <!-- Cashier -->
                            <span class="flex items-center gap-1 text-xs text-gray-600">
                                <span class="material-symbols-outlined text-sm text-gray-500">person</span>
                                <?= esc($trx['cashier_name'] ?? '-') ?>
                            </span>
                            <!-- Items -->
                            <span class="flex items-center gap-1 text-xs text-gray-600">
                                <span class="material-symbols-outlined text-sm text-gray-500">inventory_2</span>
                                <?= esc($trx['total_items'] ?? 0) ?> item<?= ($trx['total_items'] ?? 0) != 1 ? 's' : '' ?>
                            </span>
                            <!-- Payment method -->
                            <span class="uppercase text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                <?= esc($trx['payment_method'] ?? '-') ?>
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            <button onclick="openReceipt(<?= (int) $trx['transaction_id'] ?>)" title="View Receipt"
                                class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1">
                                <span class="material-symbols-outlined text-base">visibility</span>
                            </button>
                            <?php if ($canReturn): ?>
                                <button onclick="openDamagedReturnModal(<?= (int) $trx['transaction_id'] ?>)" title="Damaged Product Return"
                                    class="bg-amber-50 hover:bg-amber-100 text-amber-600 px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1 border border-amber-200">
                                    <span class="material-symbols-outlined text-base">assignment_return</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="py-16 text-center text-gray-400">
                <span class="material-symbols-outlined text-4xl block mb-3 opacity-40">receipt_long</span>
                <p class="text-sm"><?= !empty($search) ? 'No transactions match your search.' : 'No transactions found.' ?>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <!-- ── Pagination ── -->
    <?php if ($totalPages > 1): ?>
        <div
            class="px-4 sm:px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-gray-400">
            <span class="text-xs sm:text-sm">
                Showing
                <span class="text-[#1a1a1a] font-medium">
                    <?= number_format(($currentPage - 1) * $perPage + 1) ?>–<?= number_format(min($currentPage * $perPage, $total)) ?>
                </span>
                of <span class="text-[#1a1a1a] font-medium"><?= number_format($total) ?></span>
            </span>

            <div class="flex items-center gap-1 flex-wrap justify-center">
                <!-- Prev -->
                <?php if ($currentPage > 1): ?>
                    <a href="?<?= http_build_query(['search' => $search, 'page' => $currentPage - 1]) ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 transition-colors">
                        <span class="material-symbols-outlined text-base leading-none">chevron_left</span>
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $currentPage - 2);
                $end = min($totalPages, $currentPage + 2);
                ?>
                <?php if ($start > 1): ?>
                    <a href="?<?= http_build_query(['search' => $search, 'page' => 1]) ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 transition-colors text-sm">1</a>
                    <?php if ($start > 2): ?>
                        <span class="px-1 text-gray-400">…</span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                    <a href="?<?= http_build_query(['search' => $search, 'page' => $p]) ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 transition-colors text-sm <?= $p === $currentPage ? 'page-btn-active' : '' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>

                <?php if ($end < $totalPages): ?>
                    <?php if ($end < $totalPages - 1): ?>
                        <span class="px-1 text-gray-400">…</span>
                    <?php endif; ?>
                    <a href="?<?= http_build_query(['search' => $search, 'page' => $totalPages]) ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 transition-colors text-sm"><?= $totalPages ?></a>
                <?php endif; ?>

                <!-- Next -->
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?<?= http_build_query(['search' => $search, 'page' => $currentPage + 1]) ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 transition-colors">
                        <span class="material-symbols-outlined text-base leading-none">chevron_right</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

</div>
</div>

<!-- ════════════════════════════════
     DAMAGE REPORTS TAB
════════════════════════════════ -->
<div id="pane-damage" class="tab-pane hidden">
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

    <!-- ── Header ── -->
    <div class="p-4 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3 flex-wrap">
            <span class="material-symbols-outlined text-red-500 text-2xl">report_problem</span>
            <span class="text-base sm:text-lg font-semibold text-[#1a1a1a]">Damage Reports</span>
            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">
                <?= number_format(count($damageReports)) ?> record<?= count($damageReports) !== 1 ? 's' : '' ?>
            </span>
        </div>
    </div>

    <!-- ── Content ── -->
    <?php if (empty($damageReports)): ?>
        <div class="py-16 text-center text-gray-400">
            <span class="material-symbols-outlined text-4xl block mb-3 opacity-40">report_problem</span>
            <p class="text-sm">No damage reports yet.</p>
        </div>
    <?php else: ?>
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-gray-800" style="min-width:900px">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest whitespace-nowrap">Date Reported</th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">Cashier</th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">Product</th>
                        <th class="px-4 lg:px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-widest">Qty</th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">Reason</th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($damageReports as $report): ?>
                        <?php
                            $statusColors = [
                                'replaced' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'disposed' => 'bg-red-50 text-red-700 border border-red-200',
                            ];
                            $statusLabel = [
                                'replaced' => 'Replaced',
                                'disposed' => 'Disposed',
                            ];
                            $status      = $report['status'] ?? 'disposed';
                            $statusClass = $statusColors[$status] ?? 'bg-gray-100 text-gray-600';
                            $statusText  = $statusLabel[$status]  ?? ucfirst($status);
                        ?>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-all">
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-xs">
                                <?= esc(date('M d, Y H:i', strtotime($report['reported_at'] ?? ''))) ?>
                            </td>
                            <td class="px-4 lg:px-6 py-4 text-sm text-gray-700">
                                <?= esc($report['reported_by_name'] ?? '—') ?>
                            </td>
                            <td class="px-4 lg:px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <?php if (!empty($report['item_image'])): ?>
                                        <img src="<?= base_url('uploads/products/' . esc($report['item_image'])) ?>" class="w-8 h-8 rounded object-cover border border-gray-100" alt="<?= esc($report['product_name'] ?? '') ?>">
                                    <?php else: ?>
                                        <div class="w-8 h-8 rounded bg-gray-100 border border-gray-100 flex items-center justify-center flex-shrink-0">
                                            <span class="material-symbols-outlined text-gray-300 text-sm">image</span>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($report['product_name'] ?? '—') ?></p>
                                        <?php if (!empty($report['category_name'])): ?>
                                            <p class="text-[10px] text-gray-400"><?= esc($report['category_name']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 lg:px-6 py-4 text-center">
                                <span class="text-sm font-bold text-red-500"><?= (int)($report['qty_damaged'] ?? 0) ?></span>
                            </td>
                            <td class="px-4 lg:px-6 py-4 max-w-[180px]">
                                <p class="text-sm text-gray-600 truncate" title="<?= esc($report['reason'] ?? '') ?>">
                                    <?= esc($report['reason'] ?? '—') ?>
                                </p>
                            </td>
                            <td class="px-4 lg:px-6 py-4">
                                <span class="text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden divide-y divide-gray-100">
            <?php foreach ($damageReports as $report): ?>
                <?php
                    $statusColors = [
                        'replaced' => 'text-emerald-600 bg-emerald-50 border-emerald-200',
                        'disposed' => 'text-red-600 bg-red-50 border-red-200',
                    ];
                    $statusLabel = ['replaced' => 'Replaced', 'disposed' => 'Disposed'];
                    $status = $report['status'] ?? 'disposed';
                    $statusClass = $statusColors[$status] ?? 'text-gray-600 bg-gray-100';
                    $statusText = $statusLabel[$status] ?? ucfirst($status);
                ?>
                <div class="damage-card p-4 space-y-3 hover:bg-gray-50 transition-all">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-gray-500 text-xs">
                                <?= esc(date('M d, Y · H:i', strtotime($report['reported_at'] ?? ''))) ?>
                            </p>
                            <p class="text-gray-600 text-sm font-medium mt-0.5">
                                <?= esc($report['reported_by_name'] ?? '—') ?>
                            </p>
                        </div>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full border <?= $statusClass ?>">
                            <?= $statusText ?>
                        </span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <?php if (!empty($report['item_image'])): ?>
                            <img src="<?= base_url('uploads/products/' . esc($report['item_image'])) ?>" class="w-10 h-10 rounded object-cover border border-gray-100" alt="<?= esc($report['product_name'] ?? '') ?>">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded bg-gray-100 border border-gray-100 flex items-center justify-center">
                                <span class="material-symbols-outlined text-gray-300 text-base">image</span>
                            </div>
                        <?php endif; ?>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($report['product_name'] ?? '—') ?></p>
                            <p class="text-xs text-gray-500 mt-0.5"><span class="text-red-500 font-bold"><?= (int)($report['qty_damaged'] ?? 0) ?></span> damaged</p>
                        </div>
                    </div>
                    <?php if (!empty($report['reason'])): ?>
                        <p class="text-xs text-gray-600 italic">Reason: <?= esc($report['reason']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
</div>

</div><!-- /card -->


<!-- ══════════════════════════════════════════
     RECEIPT MODAL
══════════════════════════════════════════ -->
<div id="receiptModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center"
    onclick="closeReceiptOnBackdrop(event)">

    <div id="receiptBackdrop" onclick="closeReceipt()"></div>

    <div id="receiptBox"
        class="relative m-4 bg-white border border-gray-200 rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">

        <!-- Modal header -->
        <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-300 bg-gray-200 flex-shrink-0">
            <div class="flex items-center gap-2 min-w-0">
                <span class="material-symbols-outlined text-emerald-500 flex-shrink-0">receipt</span>
                <span class="font-semibold text-[#1a1a1a] text-base sm:text-lg">Receipt</span>
                <span id="receiptRef" class="font-mono text-xs text-gray-800 truncate"></span>
            </div>
        </div>

        <!-- Scrollable body -->
        <div class="overflow-y-auto flex-1">

            <!-- Loading state -->
            <div id="receiptLoading" class="flex flex-col items-center gap-3 py-16 text-gray-400">
                <svg class="animate-spin h-6 w-6 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span class="text-sm">Loading receipt…</span>
            </div>

            <!-- Receipt content -->
            <div id="receiptContent" class="hidden px-4 sm:px-6 py-5 space-y-5">

                <!-- Meta grid -->
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs mb-0.5">Cashier</p>
                        <p id="rCashier" class="text-[#1a1a1a] font-medium text-sm"></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-0.5">Date &amp; Time</p>
                        <p id="rDate" class="text-[#1a1a1a] font-medium text-sm"></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-0.5">Payment Method</p>
                        <p id="rMethod" class="text-[#1a1a1a] font-medium uppercase text-sm"></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-0.5">Status</p>
                        <p id="rStatus" class="font-semibold capitalize text-sm"></p>
                    </div>
                </div>

                <div class="border-t border-dashed border-gray-200"></div>

                <!-- Items table -->
                <div>
                    <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-2">Items Purchased</p>
                    <div class="overflow-x-auto -mx-1">
                        <table class="w-full text-sm min-w-[280px]">
                            <thead>
                                <tr class="text-gray-400 text-xs border-b border-gray-100">
                                    <th class="py-1.5 text-left font-medium">Product</th>
                                    <th class="py-1.5 text-center font-medium w-12">Qty</th>
                                    <th class="py-1.5 text-right font-medium">Price</th>
                                    <th class="py-1.5 text-right font-medium">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="rItems" class="text-gray-600 divide-y divide-gray-100"></tbody>
                        </table>
                    </div>
                    <p id="rNoItems" class="hidden text-gray-400 text-sm text-center py-4">No item details available.
                    </p>
                </div>

                <div class="border-t border-dashed border-gray-200"></div>

                <!-- Totals -->
                <div class="space-y-1.5 text-sm">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal</span>
                        <span id="rSubtotal" class="text-[#1a1a1a]"></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Tax (12%)</span>
                        <span id="rTax" class="text-[#1a1a1a]"></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Total Amount</span>
                        <span id="rTotal" class="text-emerald-600 font-semibold"></span>
                    </div>
                    <div id="rPartialPaidAtRow" class="hidden flex justify-between text-amber-700">
                        <span>Partial Paid At</span>
                        <span id="rPartialPaidAt" class="font-semibold text-amber-800">-</span>
                    </div>
                    <div id="rPartialPaidAmountRow" class="hidden flex justify-between text-amber-700">
                        <span>Partial Paid (40%)</span>
                        <span id="rPartialPaidAmount" class="font-semibold text-amber-800">₱0.00</span>
                    </div>
                    <div id="rRemainingBalanceRow" class="hidden flex justify-between text-amber-700">
                        <span>Remaining Balance</span>
                        <span id="rRemainingBalance" class="font-bold text-amber-900">₱0.00</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Payment</span>
                        <span id="rPayment" class="text-[#1a1a1a]"></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Change</span>
                        <span id="rChange" class="text-emerald-600 font-semibold"></span>
                    </div>
                </div>

                <!-- Notes -->
                <div id="rNotesWrap"
                    class="hidden bg-gray-50 border border-gray-100 rounded-lg px-4 py-3 text-sm text-gray-500">
                    <span class="text-gray-400 text-xs font-semibold uppercase tracking-wider block mb-1">Notes</span>
                    <p id="rNotes"></p>
                </div>
            </div>

            <!-- Error state -->
            <div id="receiptError" class="hidden text-center py-14 text-gray-400 text-sm">
                <span class="material-symbols-outlined text-3xl block mb-2 opacity-40">error</span>
                Could not load receipt. Please try again.
            </div>
        </div>

        <!-- Footer -->
        <div class="px-4 sm:px-6 py-4 border-t border-gray-100 flex justify-end gap-2 flex-shrink-0">
            <button onclick="printReceipt()" id="printBtn"
                class="hidden bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-1.5">
                <span class="material-symbols-outlined text-base">print</span>
                Print
            </button>
            <button onclick="closeReceipt()"
                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Include Damaged Return Modal -->
<?= $this->include('cashier/modals/damaged_return') ?>

<script>
    /* ── Debounced live search ── */
    (function () {
        const input = document.getElementById('searchInput');
        const form = document.getElementById('searchForm');
        if (!input || !form) return;
        let timer;
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const hidden = form.querySelector('input[name="page"]');
                if (hidden) hidden.value = 1;
                form.submit();
            }, 500);
        });
    })();

    /* ── Receipt Modal ── */
    const modal = document.getElementById('receiptModal');
    const loading = document.getElementById('receiptLoading');
    const content = document.getElementById('receiptContent');
    const errEl = document.getElementById('receiptError');
    const printBtn = document.getElementById('printBtn');

    // Keep modal outside page content so blur fallback doesn't blur the modal itself.
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    function openReceipt(transactionId) {
        loading.classList.remove('hidden');
        content.classList.add('hidden');
        errEl.classList.add('hidden');
        printBtn.classList.add('hidden');
        document.getElementById('receiptRef').textContent = '';
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        document.body.classList.add('receipt-open');

        fetch(`<?= base_url('cashier/transactions-history/receipt/') ?>${transactionId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(r => {
                if (!r.ok) throw new Error('Not found');
                return r.json();
            })
            .then(data => {
                populateReceipt(data);
                loading.classList.add('hidden');
                content.classList.remove('hidden');
                printBtn.classList.remove('hidden');
            })
            .catch(() => {
                loading.classList.add('hidden');
                errEl.classList.remove('hidden');
            });
    }

    function populateReceipt(d) {
        const fmt = (n) => '₱' + parseFloat(n || 0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        const fmtDate = (s) => {
            if (!s) return '-';
            const dt = new Date(s);
            return dt.toLocaleDateString('en-PH', {
                month: 'short',
                day: '2-digit',
                year: 'numeric'
            }) +
                ' ' + dt.toLocaleTimeString('en-PH', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
        };

        const items = d.items || [];
        const computedSubtotal = items.reduce((sum, item) => {
            return sum + parseFloat(item.subtotal ?? ((item.unit_price ?? item.price ?? 0) * (item.quantity ?? 0)) ?? 0);
        }, 0);
        const totalAmount = parseFloat(d.total_amount || 0);
        const taxFromPayload = parseFloat(d.tax_amount ?? 0);
        const taxAmount = Number.isFinite(taxFromPayload) && taxFromPayload > 0
            ? taxFromPayload
            : Math.max(0, totalAmount - computedSubtotal);

        document.getElementById('receiptRef').textContent = d.transaction_ref ? `· ${d.transaction_ref}` : '';
        document.getElementById('rCashier').textContent = d.cashier_name || '-';
        document.getElementById('rDate').textContent = fmtDate(d.transaction_date || d.created_at);
        document.getElementById('rMethod').textContent = d.payment_method || '-';
        document.getElementById('rSubtotal').textContent = fmt(computedSubtotal);
        document.getElementById('rTax').textContent = fmt(taxAmount);
        document.getElementById('rTotal').textContent = fmt(d.total_amount);
        document.getElementById('rPayment').textContent = fmt(d.payment_amount);
        document.getElementById('rChange').textContent = fmt(d.change_amount);

        const partialPaidAtRow = document.getElementById('rPartialPaidAtRow');
        const partialPaidAmountRow = document.getElementById('rPartialPaidAmountRow');
        const remainingBalanceRow = document.getElementById('rRemainingBalanceRow');
        const partialPaidAtEl = document.getElementById('rPartialPaidAt');
        const partialPaidAmountEl = document.getElementById('rPartialPaidAmount');
        const remainingBalanceEl = document.getElementById('rRemainingBalance');
        const isPartialReservation =
            d.is_partial_reservation === true ||
            String(d.reservation_payment_option || '').toLowerCase() === 'partial';

        if (isPartialReservation) {
            partialPaidAtEl.textContent = fmtDate(d.partial_paid_at);
            partialPaidAmountEl.textContent = fmt(d.partial_paid_amount);
            remainingBalanceEl.textContent = fmt(d.remaining_balance);
            partialPaidAtRow.classList.remove('hidden');
            partialPaidAmountRow.classList.remove('hidden');
            remainingBalanceRow.classList.remove('hidden');
        } else {
            partialPaidAtEl.textContent = '-';
            partialPaidAmountEl.textContent = '₱0.00';
            remainingBalanceEl.textContent = '₱0.00';
            partialPaidAtRow.classList.add('hidden');
            partialPaidAmountRow.classList.add('hidden');
            remainingBalanceRow.classList.add('hidden');
        }

        const statusEl = document.getElementById('rStatus');
        statusEl.textContent = d.status || 'completed';
        statusEl.className = 'font-semibold capitalize text-sm ' + ({
            voided: 'text-red-500',
            pending: 'text-amber-500',
            completed: 'text-emerald-600',
        }[d.status] || 'text-emerald-600');

        const notesWrap = document.getElementById('rNotesWrap');
        if (d.notes) {
            document.getElementById('rNotes').textContent = d.notes;
            notesWrap.classList.remove('hidden');
        } else {
            notesWrap.classList.add('hidden');
        }

        const tbody = document.getElementById('rItems');
        const noItems = document.getElementById('rNoItems');
        tbody.innerHTML = '';

        if (items.length === 0) {
            noItems.classList.remove('hidden');
        } else {
            noItems.classList.add('hidden');
            items.forEach(item => {
                const serials = parseSerialNumbers(item.serial_numbers);
                const serialHtml = serials.length > 0
                    ? `<div class="text-[11px] text-indigo-600 mt-0.5 break-words">SN: ${escHtml(serials.join(', '))}</div>`
                    : '';
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="py-2 pr-2 text-xs sm:text-sm">
                        <div>${escHtml(item.product_name ?? item.name ?? '-')}</div>
                        ${serialHtml}
                    </td>
                    <td class="py-2 text-center text-xs sm:text-sm">${escHtml(String(item.quantity ?? 1))}</td>
                    <td class="py-2 text-right text-[#1a1a1a] text-xs sm:text-sm">${fmt(item.unit_price ?? item.price ?? 0)}</td>
                    <td class="py-2 text-right text-[#1a1a1a] text-xs sm:text-sm">${fmt(item.subtotal ?? 0)}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    }

    function parseSerialNumbers(raw) {
        if (Array.isArray(raw)) {
            return [...new Set(raw.map(v => String(v ?? '').trim()).filter(v => v !== '' && v.toLowerCase() !== 'null'))];
        }

        if (typeof raw === 'string') {
            const text = raw.trim();
            if (!text || text.toLowerCase() === 'null') {
                return [];
            }

            try {
                const parsed = JSON.parse(text);
                if (Array.isArray(parsed) || typeof parsed === 'string') {
                    return parseSerialNumbers(parsed);
                }
            } catch (e) {
                // Fallback plain parsing below.
            }

            return [...new Set(text.split(/\s*[,;\n|]+\s*/g).map(v => v.trim()).filter(v => v !== '' && v.toLowerCase() !== 'null'))];
        }

        return [];
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function closeReceipt() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        document.body.classList.remove('receipt-open');
    }

    function closeReceiptOnBackdrop(e) {
        if (e.target === modal) closeReceipt();
    }

    function printReceipt() {
        window.print();
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeReceipt();
    });
</script>

<?= $this->endSection() ?>