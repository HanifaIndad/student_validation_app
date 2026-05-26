<?= $this->extend('layouts/app_main') ?>

<?= $this->section('styles') ?>
<style>
    #detailModal {
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    #detailModal.hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    #detailModal:not(.hidden) {
        opacity: 1;
        visibility: visible;
    }
    #detailBox {
        transition: transform 0.25s cubic-bezier(.34,1.56,.64,1), opacity 0.2s ease;
    }
    #detailModal.hidden #detailBox {
        transform: scale(0.92) translateY(14px);
        opacity: 0;
    }
    #detailModal:not(.hidden) #detailBox {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
    $damageReports   = $damageReports   ?? [];
    $totalReports    = $totalReports    ?? count($damageReports);
    $totalQtyDamaged = $totalQtyDamaged ?? 0;
?>

<!-- ── Page Header ─────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Damage Reports</h1>
        <p class="text-sm text-gray-500 mt-0.5">Damaged items reported by cashiers at <span class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <span class="material-symbols-outlined text-sm">calendar_today</span>
        <?= date('F d, Y') ?>
    </div>
</div>

<!-- ── KPI Cards ─────────────────────────────────────────────────────── -->
<div class="grid grid-cols-2 gap-4">

    <!-- Total Reports -->
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-white text-2xl">assignment_late</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-widest">Total Reports</p>
            <p class="text-2xl font-extrabold text-white"><?= number_format($totalReports) ?></p>
        </div>
    </div>

    <!-- Total Items Damaged -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-red-500 text-2xl">inventory_2</span>
        </div>
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Items Damaged</p>
            <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= number_format($totalQtyDamaged) ?></p>
        </div>
    </div>

</div>

<!-- ── Filters & Search ────────────────────────────────────────────── -->
<div class="bg-white border border-gray-100 rounded-xl shadow-sm p-4">
    <div class="flex flex-wrap items-center gap-3">

        <!-- Date From -->
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-gray-400 text-lg">calendar_today</span>
            <input type="date" id="filterFrom" value="<?= date('Y-m-01') ?>"
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
        </div>

        <!-- Date To -->
        <div class="flex items-center gap-1.5">
            <span class="text-gray-400 text-xs font-medium">to</span>
            <input type="date" id="filterTo" value="<?= date('Y-m-d') ?>"
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
        </div>

        <!-- Search -->
        <div class="flex items-center gap-2 flex-1 min-w-[200px]">
            <div class="relative flex-1">
                <span class="material-symbols-outlined text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 text-base">search</span>
                <input id="searchInput" type="text" placeholder="Search product or cashier…"
                    class="w-full pl-9 pr-4 bg-gray-50 border border-gray-200 text-[#1a1a1a] py-2 text-xs rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
            </div>
        </div>

        <!-- Export -->
        <button onclick="exportCSV()"
            class="flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-200 text-gray-600 hover:border-emerald-500 hover:text-emerald-600 text-xs font-bold uppercase rounded-lg transition-colors shadow-sm ml-auto">
            <span class="material-symbols-outlined text-sm">download</span> Export
        </button>

    </div>
</div>

<!-- ── Table Card ──────────────────────────────────────────────────── -->
<div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">

    <!-- Table header bar -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-red-400 text-lg">report_problem</span>
            <h3 class="text-sm font-bold text-[#1a1a1a]">Damaged Items List</h3>
            <span id="recordCount" class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                <?= number_format($totalReports) ?> record<?= $totalReports !== 1 ? 's' : '' ?>
            </span>
        </div>
        <span class="text-[11px] text-gray-400">Updated <?= date('M d, Y') ?></span>
    </div>

    <!-- Desktop Table -->
    <div class="overflow-x-auto hidden lg:block">
        <table class="w-full text-left" id="damageTable">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">#</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Date Reported</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Product</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Qty</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Reported By</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Reason</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Status</th>
                    <th class="px-5 py-3.5 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">Action</th>
                </tr>
            </thead>
            <tbody id="damageTableBody" class="divide-y divide-gray-50">

                <?php if (!empty($damageReports)): ?>
                    <?php foreach ($damageReports as $i => $report): ?>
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
                        <tr class="damage-row hover:bg-gray-50/60 transition-colors"
                            data-product="<?= strtolower(esc($report['product_name'] ?? '')) ?>"
                            data-cashier="<?= strtolower(esc($report['reported_by_name'] ?? '')) ?>"
                            data-date="<?= esc($report['reported_at'] ?? '') ?>">

                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-gray-600">
                                #<?= str_pad($i + 1, 3, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-600 whitespace-nowrap">
                                <?= date('M d, Y', strtotime($report['reported_at'])) ?>
                                <span class="block text-[10px] text-gray-400"><?= date('h:i A', strtotime($report['reported_at'])) ?></span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <?php if (!empty($report['item_image'])): ?>
                                        <img src="<?= base_url('uploads/products/' . esc($report['item_image'])) ?>"
                                            class="w-9 h-9 rounded-lg object-cover border border-gray-100 flex-shrink-0"
                                            alt="<?= esc($report['product_name'] ?? '') ?>">
                                    <?php else: ?>
                                        <div class="w-9 h-9 rounded-lg bg-gray-100 border border-gray-100 flex items-center justify-center flex-shrink-0">
                                            <span class="material-symbols-outlined text-gray-300 text-base">image</span>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1a1a1a] leading-tight"><?= esc($report['product_name'] ?? '—') ?></p>
                                        <?php if (!empty($report['category_name'])): ?>
                                            <p class="text-[10px] text-gray-400"><?= esc($report['category_name']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="text-sm font-bold text-red-500"><?= (int)($report['qty_damaged'] ?? 0) ?></span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-extrabold text-emerald-700">
                                            <?= strtoupper(substr($report['reported_by_name'] ?? 'C', 0, 1)) ?>
                                        </span>
                                    </div>
                                    <span class="text-sm text-[#1a1a1a] font-medium">
                                        <?= esc($report['reported_by_name'] ?? 'Unknown') ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 max-w-[180px]">
                                <p class="text-sm text-gray-600 truncate" title="<?= esc($report['reason'] ?? '') ?>">
                                    <?= esc($report['reason'] ?? '—') ?>
                                </p>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <button onclick='openDetail(<?= htmlspecialchars(json_encode($report), ENT_QUOTES, 'UTF-8') ?>)'
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-200 hover:border-emerald-400 hover:text-emerald-600 text-gray-600 text-xs font-bold rounded-lg transition-colors shadow-sm">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                    View
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr id="emptyState">
                        <td colspan="8" class="py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-gray-200 text-4xl">assignment_late</span>
                                </div>
                                <p class="text-sm font-semibold text-gray-400">No damage reports found</p>
                                <p class="text-xs text-gray-300">Reports submitted by cashiers will appear here</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="lg:hidden divide-y divide-gray-100" id="mobileCards">

        <?php if (!empty($damageReports)): ?>
            <?php foreach ($damageReports as $i => $report): ?>
                <?php
                    $statusColors = [
                        'replaced' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                        'disposed' => 'bg-red-50 text-red-700 border border-red-200',
                    ];
                    $statusLabel = ['replaced' => 'Replaced', 'disposed' => 'Disposed'];
                    $status      = $report['status'] ?? 'disposed';
                    $statusClass = $statusColors[$status] ?? 'bg-gray-100 text-gray-600';
                    $statusText  = $statusLabel[$status]  ?? ucfirst($status);
                ?>
                <div class="mobile-row p-4"
                    data-product="<?= strtolower(esc($report['product_name'] ?? '')) ?>"
                    data-cashier="<?= strtolower(esc($report['reported_by_name'] ?? '')) ?>"
                    data-date="<?= esc($report['reported_at'] ?? '') ?>">
                    <div class="flex items-start gap-3">
                        <?php if (!empty($report['item_image'])): ?>
                            <img src="<?= base_url('uploads/products/' . esc($report['item_image'])) ?>"
                                class="w-12 h-12 rounded-xl object-cover border border-gray-100 flex-shrink-0"
                                alt="<?= esc($report['product_name'] ?? '') ?>">
                        <?php else: ?>
                            <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-gray-300 text-xl">image</span>
                            </div>
                        <?php endif; ?>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <p class="text-sm font-bold text-[#1a1a1a] leading-tight truncate"><?= esc($report['product_name'] ?? '—') ?></p>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full flex-shrink-0 <?= $statusClass ?>"><?= $statusText ?></span>
                            </div>
                            <p class="text-xs text-gray-400 mb-2"><?= date('M d, Y · h:i A', strtotime($report['reported_at'] ?? 'now')) ?></p>
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="flex items-center gap-1 text-xs text-gray-500">
                                    <span class="material-symbols-outlined text-red-400 text-sm">broken_image</span>
                                    <?= (int)($report['qty_damaged'] ?? 0) ?> damaged
                                </span>
                                <span class="flex items-center gap-1 text-xs text-gray-500">
                                    <span class="material-symbols-outlined text-gray-400 text-sm">person</span>
                                    <?= esc($report['reported_by_name'] ?? 'Unknown') ?>
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5 line-clamp-2"><?= esc($report['reason'] ?? '') ?></p>
                        </div>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <button onclick='openDetail(<?= htmlspecialchars(json_encode($report), ENT_QUOTES, 'UTF-8') ?>)'
                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-gray-200 hover:border-emerald-400 hover:text-emerald-600 text-gray-600 text-xs font-bold rounded-lg transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-sm">visibility</span>
                            View Details
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="py-20 text-center">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-16 h-16 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-gray-200 text-4xl">assignment_late</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-400">No damage reports found</p>
                    <p class="text-xs text-gray-300">Reports submitted by cashiers will appear here</p>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- No-results row (shown by JS filter) -->
    <div id="noResults" class="hidden py-16 text-center">
        <span class="material-symbols-outlined text-5xl text-gray-200">search_off</span>
        <p class="text-sm font-semibold text-gray-400 mt-3">No matching records</p>
        <p class="text-xs text-gray-300 mt-1">Try adjusting your filters or search term</p>
    </div>

</div>

<!-- ════════════════════════════════════════════════════════════════════ -->
<!-- VIEW DETAIL MODAL                                                   -->
<!-- ════════════════════════════════════════════════════════════════════ -->
<div id="detailModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    onclick="if(event.target===this) closeDetail()">
    <div id="detailBox" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-500 text-lg">report_problem</span>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-[#1a1a1a]">Damage Report Detail</h3>
                    <p id="modalRef" class="text-[10px] text-gray-400 font-mono"></p>
                </div>
            </div>
            <button onclick="closeDetail()" class="w-8 h-8 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 space-y-5">

            <!-- Product Info -->
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div id="modalImg" class="w-16 h-16 rounded-xl border border-gray-100 overflow-hidden flex-shrink-0 bg-white flex items-center justify-center">
                    <span class="material-symbols-outlined text-gray-300 text-3xl">image</span>
                </div>
                <div>
                    <p id="modalProduct" class="text-base font-extrabold text-[#1a1a1a]">—</p>
                    <p id="modalCategory" class="text-xs text-gray-400 mt-0.5">—</p>
                    <p id="modalBarcode" class="text-xs font-mono text-gray-400 mt-0.5"></p>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 gap-4">
                <div class="bg-red-50 rounded-xl p-4 text-center">
                    <p class="text-[10px] font-bold text-red-400 uppercase tracking-widest mb-1">Qty Damaged</p>
                    <p id="modalQty" class="text-3xl font-extrabold text-red-600">—</p>
                    <p class="text-[10px] text-red-400 mt-0.5">units</p>
                </div>
            </div>

            <!-- Cashier & Date -->
            <div class="grid grid-cols-2 gap-3">
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <span class="material-symbols-outlined text-gray-400 text-lg">person</span>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Reported By</p>
                        <p id="modalCashier" class="text-sm font-semibold text-[#1a1a1a]">—</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <span class="material-symbols-outlined text-gray-400 text-lg">schedule</span>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Date & Time</p>
                        <p id="modalDate" class="text-sm font-semibold text-[#1a1a1a]">—</p>
                    </div>
                </div>
            </div>

            <!-- Reason -->
            <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-amber-500 text-base">warning</span>
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest">Reason for Damage</p>
                </div>
                <p id="modalReason" class="text-sm text-gray-700 leading-relaxed">—</p>
            </div>

            <!-- Status -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-400 text-base">info</span>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Status</span>
                </div>
                <span id="modalStatus" class="text-xs font-bold uppercase px-3 py-1 rounded-full"></span>
            </div>

        </div>

        <!-- Modal Footer -->
        <div class="flex items-center gap-2 px-6 py-4 bg-gray-50 border-t border-gray-100">
            <button onclick="closeDetail()"
                class="flex-1 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 text-xs font-bold uppercase rounded-lg hover:bg-gray-50 transition-colors">
                Close
            </button>
        </div>

    </div>
</div>

<!-- ── Scripts ─────────────────────────────────────────────────────── -->
<script>
(function () {

    /* ── Filter / Search ── */
    const searchInput  = document.getElementById('searchInput');
    const filterFrom   = document.getElementById('filterFrom');
    const filterTo     = document.getElementById('filterTo');
    const noResults    = document.getElementById('noResults');

    function applyFilters() {
        const q    = searchInput.value.toLowerCase().trim();
        const from = filterFrom.value ? new Date(filterFrom.value) : null;
        const to   = filterTo.value   ? new Date(filterTo.value + 'T23:59:59') : null;

        const rows  = document.querySelectorAll('.damage-row');
        const cards = document.querySelectorAll('.mobile-row');

        let visible = 0;

        function matchRow(el) {
            const elProduct = el.dataset.product || '';
            const elCashier = el.dataset.cashier || '';
            const elDate    = el.dataset.date    ? new Date(el.dataset.date) : null;

            if (q && !elProduct.includes(q) && !elCashier.includes(q)) return false;
            if (from && elDate && elDate < from) return false;
            if (to   && elDate && elDate > to)   return false;
            return true;
        }

        rows.forEach(row => {
            const show = matchRow(row);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        cards.forEach(card => {
            card.style.display = matchRow(card) ? '' : 'none';
        });

        noResults.style.display = (visible === 0 && rows.length > 0) ? '' : 'none';
        document.getElementById('recordCount').textContent =
            visible + ' record' + (visible !== 1 ? 's' : '');
    }

    searchInput.addEventListener('input', applyFilters);
    filterFrom.addEventListener('change', applyFilters);
    filterTo.addEventListener('change', applyFilters);

    /* ── Modal ── */
    let currentReport = null;

    window.openDetail = function(report) {
        currentReport = report;

        document.getElementById('modalRef').textContent     = report.return_ref ? 'RET ' + report.return_ref : (report.damage_id ? '#DR-' + String(report.damage_id).padStart(4, '0') : '');
        document.getElementById('modalProduct').textContent = report.product_name || '—';
        document.getElementById('modalCategory').textContent= report.category_name || '—';
        document.getElementById('modalBarcode').textContent = report.barcode ? 'SKU: ' + report.barcode : '';
        document.getElementById('modalQty').textContent     = report.qty_damaged || 0;
        document.getElementById('modalCashier').textContent = report.reported_by_name || '—';

        if (report.reported_at) {
            const d = new Date(report.reported_at);
            document.getElementById('modalDate').textContent = d.toLocaleDateString('en-PH', {month:'short',day:'numeric',year:'numeric'}) + ' · ' + d.toLocaleTimeString('en-PH', {hour:'2-digit', minute:'2-digit'});
        } else {
            document.getElementById('modalDate').textContent = '—';
        }

        document.getElementById('modalReason').textContent  = report.reason || '—';

        const statusColors = {
            replaced: 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            disposed: 'bg-red-50 text-red-700 border border-red-200',
        };
        const statusLabel = { replaced: 'Replaced', disposed: 'Disposed' };
        const status = report.status || 'disposed';
        const modalStatus = document.getElementById('modalStatus');
        modalStatus.textContent = statusLabel[status] || status;
        modalStatus.className   = 'text-xs font-bold uppercase px-3 py-1 rounded-full ' + (statusColors[status] || 'bg-gray-100 text-gray-600');

        // Product image
        const imgEl = document.getElementById('modalImg');
        if (report.item_image) {
            imgEl.innerHTML = `<img src="<?= base_url('uploads/products/') ?>${report.item_image}" class="w-full h-full object-cover" alt="">`;
        } else {
            imgEl.innerHTML = `<span class="material-symbols-outlined text-gray-300 text-3xl">image</span>`;
        }

        document.getElementById('detailModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    window.closeDetail = function() {
        document.getElementById('detailModal').classList.add('hidden');
        document.body.style.overflow = '';
        currentReport = null;
    };

    /* ── Export CSV (stub) ── */
    window.exportCSV = function() {
        const params = new URLSearchParams();
        const from = filterFrom.value.trim();
        const to = filterTo.value.trim();
        const search = searchInput.value.trim();

        if (from) params.set('from', from);
        if (to) params.set('to', to);
        if (search) params.set('search', search);

        const url = `<?= base_url('admin/damage-reports/export') ?>${params.toString() ? '?' + params.toString() : ''}`;
        window.location.href = url;
    };

    // Keyboard: Esc closes modal
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeDetail();
    });

})();
</script>


<?= $this->endSection() ?>