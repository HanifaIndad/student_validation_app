<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Reservations</h1>
        <p class="text-sm text-gray-500 mt-0.5">Manage customer pick-up reservations</p>
    </div>
    <div class="flex items-center gap-2 text-xs text-gray-400">
        <span class="material-symbols-outlined text-sm">calendar_today</span>
        <?= date('F d, Y') ?>
    </div>
</div>

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-1 bg-gray-100 rounded-xl p-1 w-fit mb-5">
    <?php
    $filters = ['' => 'All', 'pending' => 'Pending', 'ready_to_pickup' => 'Ready to Pickup'];
    foreach ($filters as $val => $label):
        $active = ($filter ?? '') === $val;
        ?>
        <a href="<?= base_url('cashier/reservations' . ($val ? '?status=' . urlencode($val) : '')) ?>"
            class="px-4 py-2 text-xs font-bold uppercase tracking-wider rounded-lg transition-all <?= $active ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Reservations Table -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <?php if (empty($reservations)): ?>
        <div class="py-20 text-center">
            <span class="material-symbols-outlined text-5xl text-gray-200">bookmark</span>
            <p class="text-sm font-semibold text-gray-400 mt-3">No reservations found</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Ref #</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Customer</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">
                            Items</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-right">
                            Amount</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">
                            Payment Option</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">
                            Status</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest">Date</th>
                        <th class="px-5 py-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest text-center">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($reservations as $r): ?>
                        <tr class="hover:bg-gray-50/60 transition-colors" id="row-<?= $r['reservation_id'] ?>">
                            <td class="px-5 py-3.5">
                                <span
                                    class="text-xs font-bold text-[#1a1a1a] font-mono"><?= esc($r['reservation_ref']) ?></span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span
                                            class="text-[10px] font-extrabold text-emerald-600"><?= strtoupper(substr($r['customer_name'], 0, 1)) ?></span>
                                    </div>
                                    <span class="text-sm font-semibold text-[#1a1a1a]"><?= esc($r['customer_name']) ?></span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-center text-sm font-semibold text-[#1a1a1a]">
                                <?= (int) $r['total_items'] ?>
                            </td>
                            <td class="px-5 py-3.5 text-right text-sm font-bold text-emerald-600">
                                ₱<?= number_format((float) $r['total_amount'], 2) ?></td>
                            <td class="px-5 py-3.5 text-center">
                                <?php
                                $paymentOption = strtolower((string) ($r['payment_option'] ?? ''));
                                $paymentLabel = $paymentOption === 'partial'
                                    ? 'Partial Pay'
                                    : (in_array($paymentOption, ['full', 'fullpayment'], true) ? 'Full Payment' : 'Not Set');
                                $paymentClass = match (true) {
                                    $paymentOption === 'partial' => 'bg-amber-100 text-amber-700',
                                    in_array($paymentOption, ['full', 'fullpayment'], true) => 'bg-emerald-100 text-emerald-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                ?>
                                <span class="inline-block text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?= $paymentClass ?>">
                                    <?= esc($paymentLabel) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <?php
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'ready_to_pickup' => 'bg-blue-100 text-blue-700',
                                    'completed' => 'bg-emerald-100 text-emerald-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    'expired' => 'bg-gray-100 text-gray-500',
                                ];
                                $sc = $statusColors[$r['status']] ?? 'bg-gray-100 text-gray-500';
                                ?>
                                <?php $statusLabels = ['pending' => 'Pending', 'ready_to_pickup' => 'Ready to Pickup', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'expired' => 'Expired']; ?>
                                <span
                                    class="status-badge inline-block text-[10px] font-bold uppercase px-2.5 py-1 rounded-full <?= $sc ?>"><?= esc($statusLabels[$r['status']] ?? $r['status']) ?></span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-500"><?= date('M d, g:i A', strtotime($r['created_at'])) ?>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="viewReservation(<?= $r['reservation_id'] ?>)"
                                        class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-[#1a1a1a] transition-colors"
                                        title="View Details">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </button>
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <button onclick="updateStatus(<?= $r['reservation_id'] ?>, 'ready_to_pickup')"
                                            class="p-1.5 rounded-lg hover:bg-blue-50 text-gray-400 hover:text-blue-600 transition-colors"
                                            title="Ready to Pickup">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

    <!-- Modal Content -->
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden max-h-[90vh]">
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-200">
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#1a1a1a]">Reservation Details</h2>
            <button onclick="closeModal()"
                class="text-gray-1000 hover:text-[#1a1a1a] transition-colors flex-shrink-0 ml-2">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Modal Body -->
        <div id="modalBody" class="flex-1 overflow-y-auto px-6 py-5 custom-scrollbar">
            <div class="py-12 flex flex-col items-center justify-center">
                <span class="material-symbols-outlined text-gray-300 text-4xl mb-2 animate-spin">refresh</span>
                <p class="text-gray-400 text-sm font-medium tracking-wide">Loading details…</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const BASE = '<?= base_url() ?>';
    const reservationProductImageBase = '<?= base_url('uploads/products/') ?>';
    const reservationProductImageFallback = 'https://placehold.co/56x56/e5e7eb/9ca3af?text=No+Image';
    const reservationReceiptBase = '<?= base_url() ?>';

    // CSRF helper (reuse from existing pattern)
    function getCsrf() {
        const el = document.querySelector('meta[name="X-CSRF-TOKEN"]') ||
            document.querySelector('input[name="csrf_test_name"]');
        if (!el) return { name: 'csrf_test_name', value: '' };
        return { name: el.getAttribute('name') || 'csrf_test_name', value: el.getAttribute('content') || el.value || '' };
    }

    async function viewReservation(id) {
        document.getElementById('detailModal').classList.remove('hidden');
        document.getElementById('modalBody').innerHTML = `
        <div class="py-12 flex flex-col items-center justify-center">
            <span class="material-symbols-outlined text-gray-300 text-4xl mb-2 animate-spin">refresh</span>
            <p class="text-gray-400 text-sm font-medium tracking-wide">Loading details…</p>
        </div>
    `;

        try {
            const res = await fetch(BASE + 'cashier/reservations/view/' + id);
            const data = await res.json();

            const paymentOption = String(data.payment_option || '').toLowerCase();
            const isFullPayment = paymentOption === 'full' || paymentOption === 'fullpayment';
            const isPartialPayment = paymentOption === 'partial';
            const showProcessedBy = Boolean(data.processed_by_name);
            const showPickupDate = !isPartialPayment && Boolean(data.pickup_at);
            const isReadyOrCompleted = data.status === 'ready_to_pickup' || data.status === 'completed';
            const fullPaymentStatusLabel = isReadyOrCompleted ? 'Paid' : 'Processing...';
            const fullPaymentStatusClass = isReadyOrCompleted ? 'text-emerald-600' : 'text-emerald-500';

        const statusLabelMap = { pending: 'Pending', ready_to_pickup: 'Ready to Pickup', completed: 'Completed', cancelled: 'Cancelled', expired: 'Expired' };
            const statusMap = {
                pending: 'bg-amber-100 text-amber-700',
                ready_to_pickup: 'bg-blue-100 text-blue-700',
                completed: 'bg-emerald-100 text-emerald-700',
                cancelled: 'bg-red-100 text-red-700',
                expired: 'bg-gray-100 text-gray-500',
            };

            let itemsHtml = data.items.map(i => {
                const imageSrc = i.item_image ? reservationProductImageBase + i.item_image : reservationProductImageFallback;
                return `
            <div class="flex items-center justify-between gap-3 py-2.5 border-b border-gray-50 last:border-0">
                <div class="w-12 h-12 bg-white border border-gray-200 flex-shrink-0 overflow-hidden rounded-md">
                    <img src="${imageSrc}" alt="${i.product_name}" class="w-full h-full object-cover" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-[#1a1a1a] truncate">${i.product_name}</p>
                    <p class="text-xs text-gray-400">₱${Number(i.unit_price).toFixed(2)} × ${i.quantity}</p>
                </div>
                <span class="text-sm font-bold text-[#1a1a1a]">₱${Number(i.subtotal).toFixed(2)}</span>
            </div>
        `;
            }).join('');

            const totalWithTax = Number(data.total_amount) || 0;
            const subtotalAmount = Number((totalWithTax / 1.12).toFixed(2));
            const taxAmount = Number((totalWithTax - subtotalAmount).toFixed(2));
            const partialDownpayment = Number((totalWithTax * 0.4).toFixed(2));
            const partialRemaining = Number((totalWithTax - partialDownpayment).toFixed(2));
            const paymentReference = String(data.payment_reference || '').trim();
            const paymentReceipt = String(data.payment_receipt || '').trim();
            const receiptUrl = paymentReceipt ? reservationReceiptBase + paymentReceipt : '';

            document.getElementById('modalBody').innerHTML = `
            <div class="space-y-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Item No.</p>
                            <p class="text-sm font-semibold text-[#1a1a1a]">${data.total_items}</p>
                        </div>
                        <span class="font-mono text-lg font-bold">${data.reservation_ref}</span>
                    </div>
                    <span class="text-[9px] font-bold uppercase px-2.5 py-1 rounded-full ${statusMap[data.status] || 'bg-gray-100 text-gray-500'}">${statusLabelMap[data.status] || data.status}</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Customer</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">${data.customer_name}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Reserve Date</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">${new Date(data.created_at).toLocaleString()}</p>
                    </div>
                    ${(showProcessedBy || showPickupDate) ? `
                    ${showProcessedBy ? `
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Processed By</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">${data.processed_by_name || '—'}</p>
                    </div>` : ''}
                    ${showPickupDate ? `
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pickup Date</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">${new Date(data.pickup_at).toLocaleDateString()}</p>
                    </div>` : ''}
                    ` : ''}
                </div>

                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Products</p>
                    <div class="bg-gray-50 rounded-lg p-3">
                        ${itemsHtml}
                    </div>
                </div>

                ${(paymentReference || paymentReceipt) ? `
                <div class="border-t border-gray-100 pt-3 space-y-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">GCash Verification</p>
                    ${paymentReference ? `
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Reference Number</p>
                        <p class="text-sm font-semibold text-[#1a1a1a] font-mono break-all text-right">${paymentReference}</p>
                    </div>` : ''}
                    ${paymentReceipt ? `
                    <div class="space-y-2">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Receipt / Screenshot</p>
                        <a href="${receiptUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-bold text-[#1a1a1a] hover:border-emerald-300 hover:text-emerald-700 transition-colors">
                            <span class="material-symbols-outlined text-base">receipt_long</span>
                            Open Uploaded Receipt
                        </a>
                    </div>` : ''}
                </div>` : ''}

                <div class="border-t border-gray-100 pt-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subtotal</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">₱${subtotalAmount.toFixed(2)}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tax (12%)</p>
                        <p class="text-sm font-semibold text-[#1a1a1a]">₱${taxAmount.toFixed(2)}</p>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Total</p>
                        <p class="text-base font-bold text-emerald-600">₱${totalWithTax.toFixed(2)}</p>
                    </div>

                    ${(isFullPayment || isPartialPayment) ? `
                    <div class="pt-2 border-t border-gray-200">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Payment Breakdown</p>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Payment Option</p>
                                <p class="text-xs font-bold text-[#1a1a1a]">${isPartialPayment ? 'Partial Pay' : 'Full Payment'}</p>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Amount Paid</p>
                                <p class="text-sm font-semibold text-[#1a1a1a]">₱${isPartialPayment ? partialDownpayment.toFixed(2) : totalWithTax.toFixed(2)}</p>
                            </div>
                            ${isPartialPayment ? `
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Remaining Balance</p>
                                <p class="text-sm font-semibold text-amber-600">₱${partialRemaining.toFixed(2)}</p>
                            </div>
                            ` : ''}
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Status</p>
                                <p class="text-sm font-bold ${isPartialPayment ? 'text-amber-600' : fullPaymentStatusClass} uppercase">${isPartialPayment ? 'Partially Paid' : fullPaymentStatusLabel}</p>
                            </div>
                            ${isPartialPayment ? `
                            <div class="rounded-md border border-amber-200 bg-amber-50 px-2.5 py-2 mt-1">
                                <p class="text-[10px] text-amber-800">Reservation must be completed within 2 days, otherwise it will be cancelled.</p>
                            </div>
                            ` : ''}
                        </div>
                    </div>` : ''}
                </div>
            </div>
        `;
        } catch (e) {
            document.getElementById('modalBody').innerHTML = '<p class="text-red-500 text-sm text-center py-12">Failed to load details.</p>';
        }
    }

    function closeModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    function applyStatusToRow(id, status) {
        const row = document.getElementById('row-' + id);
        if (!row) return;

        const statusBadge = row.querySelector('.status-badge');
        const statusLabelMap = {
            pending: 'Pending',
            ready_to_pickup: 'Ready to Pickup',
            completed: 'Completed',
            cancelled: 'Cancelled',
            expired: 'Expired'
        };
        const statusClassMap = {
            pending: 'bg-amber-100 text-amber-700',
            ready_to_pickup: 'bg-blue-100 text-blue-700',
            completed: 'bg-emerald-100 text-emerald-700',
            cancelled: 'bg-red-100 text-red-700',
            expired: 'bg-gray-100 text-gray-500'
        };

        if (statusBadge) {
            statusBadge.className = 'status-badge inline-block text-[10px] font-bold uppercase px-2.5 py-1 rounded-full ' + (statusClassMap[status] || 'bg-gray-100 text-gray-500');
            statusBadge.textContent = statusLabelMap[status] || status;
        }

        if (status !== 'pending') {
            const readyBtn = row.querySelector('button[title="Ready to Pickup"]');
            if (readyBtn) {
                readyBtn.remove();
            }
        }
    }

    async function updateStatus(id, status) {
        const labels = { ready_to_pickup: 'mark as ready to pickup', completed: 'complete', cancelled: 'cancel' };
        const prompt = await Swal.fire({
            icon: 'question',
            title: 'Confirm Action',
            text: `Are you sure you want to ${labels[status]} this reservation?`,
            showCancelButton: true,
            confirmButtonText: 'Yes, Continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#059669',
            cancelButtonColor: '#4b5563'
        });

        if (!prompt.isConfirmed) return;

        try {
            const res = await fetch(BASE + 'cashier/reservations/status/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'status=' + encodeURIComponent(status)
            });
            const data = await res.json();
            if (data.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message || 'Reservation status updated successfully.',
                    confirmButtonColor: '#059669'
                });
                applyStatusToRow(id, status);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: data.message || 'Failed to update.',
                    confirmButtonColor: '#111827'
                });
            }
        } catch (e) {
            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Please try again.',
                confirmButtonColor: '#111827'
            });
        }
    }

    // Close modal on Escape
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
<?= $this->endSection() ?>