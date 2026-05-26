<?= $this->extend('layouts/web_main') ?>

<?= $this->section('styles') ?>
<style>
    @keyframes reservationNoticeEnter {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes reservationIconPulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.08);
        }
    }

    .reservation-notice-card {
        animation: reservationNoticeEnter 420ms ease-out;
        transition: transform 220ms ease, box-shadow 220ms ease;
        will-change: transform;
    }

    .reservation-notice-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(217, 119, 6, 0.12);
    }

    .reservation-notice-icon {
        animation: reservationIconPulse 1.8s ease-in-out infinite;
        transform-origin: center;
    }

    @media (prefers-reduced-motion: reduce) {
        .reservation-notice-card,
        .reservation-notice-icon {
            animation: none;
            transition: none;
        }

        .reservation-waiting-animate {
            animation: none;
        }
    }

    @keyframes waitingVerificationPulse {
        0%,
        100% {
            opacity: 1;
            transform: scale(1);
            text-shadow: 0 0 0 rgba(217, 119, 6, 0);
        }
        50% {
            opacity: 0.82;
            transform: scale(1.02);
            text-shadow: 0 0 10px rgba(217, 119, 6, 0.28);
        }
    }

    .reservation-waiting-animate {
        display: inline-block;
        animation: waitingVerificationPulse 1.4s ease-in-out infinite;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="max-w-5xl mx-auto px-4 py-12">

    <!-- Header -->
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-extrabold uppercase tracking-tight text-[#1a1a1a]">Reservation</h1>
        <p class="text-sm text-gray-500 mt-2">View your past and current pick-up reservations</p>
        <div class="reservation-notice-card mt-5 mx-auto max-w-3xl text-left rounded-xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 px-4 sm:px-5 py-4 shadow-sm">
            <div class="flex items-start gap-3">
            <span class="reservation-notice-icon material-symbols-outlined text-amber-600 text-xl mt-0.5">schedule</span>
                <div class="min-w-0 flex-1">
                    <p class="text-[10px] uppercase tracking-widest font-bold text-amber-700">Reservation Reminder</p>
                    <div class="mt-2 space-y-2">
                        <p class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                            <span class="inline-block mr-1 text-[10px] font-bold uppercase tracking-wider bg-amber-100 border border-amber-200 text-amber-700 rounded px-2 py-0.5">EN</span>
                            Kindly wait for the cashier to confirm your reservation before proceeding to the shop for pickup and payment.
                        </p>
                        <p class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                            <span class="inline-block mr-1 text-[10px] font-bold uppercase tracking-wider bg-amber-100 border border-amber-200 text-amber-700 rounded px-2 py-0.5">Bisaya</span>
                            Palihug hulata ang confirmation sa cashier bago mo adto sa shop para sa pagkuha sa imong gi-reserve ug pagbayad.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
        $requestStatus = service('request')->getGet('status');
        $allowedStatuses = ['pending', 'ready_to_pickup', 'completed', 'cancelled'];
        $selectedStatus = in_array($requestStatus, $allowedStatuses, true) ? $requestStatus : 'pending';
        $filteredReservations = array_values(array_filter($reservations, static function ($reservation) use ($selectedStatus) {
            return ($reservation['status'] ?? '') === $selectedStatus;
        }));
        $statusTabs = [
            'pending' => 'Pending',
            'ready_to_pickup' => 'Ready to Pickup',
            'completed' => 'Completed',
            'cancelled' => 'Canceled',
        ];
    ?>

    <div class="flex flex-wrap justify-center gap-2 mb-8">
        <?php foreach ($statusTabs as $statusKey => $statusLabel): ?>
            <?php $isActive = $selectedStatus === $statusKey; ?>
            <a href="<?= base_url('customer/reservations?status=' . urlencode($statusKey)) ?>"
               class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg border transition-colors <?= $isActive ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-400 hover:text-black' ?>">
                <?= esc($statusLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($filteredReservations)): ?>
    <!-- Empty State -->
    <div class="text-center py-24 bg-gray-50 border border-gray-100 rounded-2xl">
        <span class="material-symbols-outlined text-6xl text-gray-300 mb-4 block">history</span>
        <p class="text-gray-500 uppercase tracking-widest text-sm mb-6">No reservations found.</p>
        <a href="<?= base_url('/') ?>"
           class="inline-block text-[10px] uppercase font-bold bg-black text-white px-8 py-3 hover:bg-gray-800 transition-colors">
            Start Shopping
        </a>
    </div>
    <?php else: ?>

    <!-- Reservations List -->
    <div class="space-y-6">
        <?php foreach ($filteredReservations as $r): ?>
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow">
            
            <!-- Reservation Header -->
            <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-gray-400 mb-0.5">Reference #</p>
                        <p class="text-[20px] font-black font-mono text-[#1a1a1a]"><?= esc($r['reservation_ref']) ?></p>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-gray-400 mb-0.5">Date Reserved</p>
                        <p class="text-xs font-semibold text-[#1a1a1a]"><?= date('F d, Y', strtotime($r['created_at'])) ?></p>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-gray-400 mb-0.5">Status</p>
                        <?php
                            $sc = ['pending' => 'bg-amber-100 text-amber-700', 'ready_to_pickup' => 'bg-blue-100 text-blue-700', 'completed' => 'bg-emerald-100 text-emerald-700', 'cancelled' => 'bg-red-100 text-red-700', 'expired' => 'bg-gray-100 text-gray-500'][$r['status']] ?? 'bg-gray-100 text-gray-500';
                            $statusLabel = ['pending' => 'Pending', 'ready_to_pickup' => 'Ready to Pickup', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'expired' => 'Expired'][$r['status']] ?? $r['status'];
                            $paymentOption = strtolower((string) ($r['payment_option'] ?? ''));
                            $paymentLabel = $paymentOption === 'partial'
                                ? 'Partial Pay'
                                : ($paymentOption === 'full' ? 'Full Payment' : 'Not Set');
                            $amountLabel = $paymentOption === 'partial'
                                ? 'Remaining Balance'
                                : ($paymentOption === 'full' ? '' : 'Total Amount');
                            $totalWithVat = (float) ($r['total_amount'] ?? 0);
                            $remainingBalance = round($totalWithVat * 0.60, 2);
                            $displayAmount = $paymentOption === 'partial' ? $remainingBalance : $totalWithVat;
                            $isReadyOrCompleted = in_array(($r['status'] ?? ''), ['ready_to_pickup', 'completed'], true);
                            $displayAmountText = $paymentOption === 'full'
                                ? ($isReadyOrCompleted ? 'PAID' : 'WAITING FOR VERIFICATION.....')
                                : '₱' . number_format($displayAmount, 2);
                            $displayAmountClass = $paymentOption === 'full'
                                ? ($isReadyOrCompleted ? 'text-emerald-600' : 'text-amber-600')
                                : 'text-emerald-600';
                        ?>
                        <span class="inline-block text-[9px] uppercase font-bold px-2 py-0.5 rounded-sm <?= $sc ?>">
                            <?= esc($statusLabel) ?>
                        </span>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                    <div>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-gray-400 mb-0.5">Payment</p>
                        <span class="inline-block text-[9px] uppercase font-bold px-2 py-0.5 rounded-sm bg-emerald-100 text-emerald-700">
                            <?= esc($paymentLabel) ?>
                        </span>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <?php if ($amountLabel !== ''): ?>
                        <p class="text-[10px] uppercase font-bold tracking-widest text-gray-400 mb-0.5\"><?= esc($amountLabel) ?></p>
                    <?php endif; ?>
                    <p class="<?= ($paymentOption === 'full' && !$isReadyOrCompleted) ? 'text-xs sm:text-sm reservation-waiting-animate' : 'text-lg' ?> font-black <?= esc($displayAmountClass) ?>\"><?= esc($displayAmountText) ?></p>
                </div>
            </div>

            <!-- Reservation Body & Actions -->
            <div class="px-6 py-4 flex justify-between items-center bg-white">
                <p class="text-xs text-gray-600 font-medium">
                    <span class="font-bold text-black"><?= (int)$r['total_items'] ?></span> item(s) reserved.
                </p>
                <div class="flex items-center gap-3">
                    <?php if ($r['status'] === 'pending' && strtolower((string) ($r['payment_option'] ?? '')) !== 'full'): ?>
                        <button onclick="cancelReservation(<?= $r['reservation_id'] ?>)"
                            class="text-[10px] uppercase font-bold tracking-widest text-red-500 hover:text-red-700 transition-colors flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">cancel</span>
                            Cancel
                        </button>
                    <?php endif; ?>
                    <button onclick="viewCustomerReservation(<?= $r['reservation_id'] ?>)" 
                            class="text-[10px] uppercase font-bold tracking-widest text-black hover:text-emerald-600 transition-colors flex items-center gap-1 group">
                        View Details
                        <span class="material-symbols-outlined text-sm transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</section>

<!-- Detail Modal for Customer -->
<div id="customerDetailModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" onclick="closeCustomerModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative w-full max-w-lg bg-white shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-b border-gray-100">
            <div>
                <h2 class="text-sm font-extrabold uppercase tracking-widest text-[#1a1a1a]">Reservation Details</h2>
                <p id="modalRef" class="text-xs text-gray-500 font-mono mt-0.5"></p>
            </div>
            <button onclick="closeCustomerModal()" class="text-gray-400 hover:text-black p-1 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <!-- Body -->
        <div id="customerModalBody" class="flex-1 overflow-y-auto w-full custom-scrollbar">
            <!-- Loader -->
            <div class="py-16 flex flex-col items-center justify-center">
                <span class="material-symbols-outlined text-gray-300 text-4xl mb-3 animate-spin">refresh</span>
                <p class="text-xs uppercase font-bold tracking-widest text-gray-400">Loading details...</p>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
            <button onclick="closeCustomerModal()" class="text-[10px] uppercase font-bold bg-black text-white px-6 py-2 hover:bg-gray-800 transition-colors">
                Close
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const custBase = '<?= base_url() ?>';
    const reservationProductImageBase = '<?= base_url('uploads/products/') ?>';
    const reservationProductImageFallback = 'https://placehold.co/56x56/e5e7eb/9ca3af?text=No+Image';

    async function cancelReservation(id) {
        const prompt = await Swal.fire({
            icon: 'warning',
            title: 'Cancel Reservation?',
            text: 'Are you sure you want to cancel this reservation?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Cancel',
            cancelButtonText: 'Keep Reservation',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#111827'
        });

        if (!prompt.isConfirmed) return;

        const res = await fetch(custBase + 'customer/reservations/cancel/' + id, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: '<?= csrf_token() ?>=' + encodeURIComponent('<?= csrf_hash() ?>')
        });
        const data = await res.json();
        if (data.success) {
            location.reload();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Cancellation Failed',
                text: data.message || 'Failed to cancel reservation.',
                confirmButtonColor: '#111827'
            });
        }
    }

    async function viewCustomerReservation(id) {
        document.getElementById('customerDetailModal').classList.remove('hidden');
        document.getElementById('customerModalBody').innerHTML = `
            <div class="py-16 flex flex-col items-center justify-center">
                <span class="material-symbols-outlined text-gray-300 text-4xl mb-3 animate-spin">refresh</span>
                <p class="text-xs uppercase font-bold tracking-widest text-gray-400">Loading details...</p>
            </div>
        `;
        document.getElementById('modalRef').textContent = '';

        try {
            const res = await fetch(custBase + 'customer/reservations/view/' + id);
            if (!res.ok) throw new Error('Network response was not ok');
            const data = await res.json();
            const paymentOption = String(data.payment_option || '').toLowerCase();
            const paymentOptionLabel = paymentOption === 'partial'
                ? 'Partial Pay'
                : (paymentOption === 'full' ? 'Full Payment' : 'Not Set');
            const totalWithVat = Number(data.total_amount || 0);
            const subtotal = Number((totalWithVat / 1.12).toFixed(2));
            const vatAmount = Number((totalWithVat - subtotal).toFixed(2));
            const amountPaid = paymentOption === 'partial'
                ? Number((totalWithVat * 0.40).toFixed(2))
                : totalWithVat;
            const remainingBalance = paymentOption === 'partial'
                ? Number((totalWithVat - amountPaid).toFixed(2))
                : 0;
            const isReadyOrCompleted = data.status === 'ready_to_pickup' || data.status === 'completed';
            const remainingLabel = paymentOption === 'full' ? 'Payment Status' : 'Remaining Balance';
            const remainingBalanceText = paymentOption === 'full'
                ? (isReadyOrCompleted ? 'PAID' : 'WAITING FOR VERIFICATION.....')
                : `₱${remainingBalance.toFixed(2)}`;
            const remainingBalanceClass = paymentOption === 'full'
                ? (isReadyOrCompleted ? 'text-emerald-600' : 'text-amber-600')
                : 'text-emerald-600';
            const waitingStatusEffectClass = (paymentOption === 'full' && !isReadyOrCompleted)
                ? 'reservation-waiting-animate'
                : '';
            
            document.getElementById('modalRef').textContent = data.reservation_ref;

            let itemsHtml = data.items.map(i => {
                let details = [];
                if (i.category_name) details.push(i.category_name);
                if (i.eliquid_flavor) details.push(i.eliquid_flavor);
                if (i.disposable_flavor) details.push(i.disposable_flavor);
                if (i.nicotine_strength) details.push(i.nicotine_strength);
                if (i.color) details.push(i.color);
                let detailStr = details.length ? `<p class="text-[10px] text-gray-400 uppercase tracking-wider">${details.join(' · ')}</p>` : '';
                const imageSrc = i.item_image ? reservationProductImageBase + i.item_image : reservationProductImageFallback;
                return `
                <div class="flex items-center gap-4 py-3 border-b border-gray-100 last:border-0 px-6 hover:bg-gray-50/50 transition-colors">
                    <div class="w-14 h-14 bg-gray-50 flex-shrink-0 overflow-hidden border border-gray-100">
                        <img src="${imageSrc}" alt="${i.product_name}" class="w-full h-full object-cover" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-[#1a1a1a] truncate">${i.product_name}</p>
                        ${detailStr}
                        <p class="text-xs text-gray-800 font-semibold mt-0.5">₱${Number(i.unit_price).toFixed(2)} × ${i.quantity}</p>
                    </div>
                </div>
            `}).join('');

            document.getElementById('customerModalBody').innerHTML = `
                <div class="bg-white">
                    <div class="flex items-center justify-between px-6 py-3 bg-gray-50 border-b border-gray-100">
                        <span class="text-[10px] uppercase font-bold tracking-widest text-gray-500">Reserved Items</span>
                        <span class="text-xs font-bold text-black">${data.total_items} items</span>
                    </div>
                    <div class="divide-y divide-gray-50">
                        ${itemsHtml}
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Subtotal</span>
                            <span class="text-sm font-bold text-[#1a1a1a]">₱${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Tax (12%)</span>
                            <span class="text-sm font-bold text-[#1a1a1a]">₱${vatAmount.toFixed(2)}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Total (with VAT)</span>
                            <span class="text-sm font-bold text-[#1a1a1a]">₱${totalWithVat.toFixed(2)}</span>
                        </div>
                        <div class="pt-2 border-t border-gray-200">
                            <p class="text-[10px] uppercase font-bold tracking-widest text-gray-700 mb-2">Payment Breakdown</p>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Payment Option</span>
                                    <span class="text-xs font-bold text-[#1a1a1a]">${paymentOptionLabel}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-gray-600">Amount Paid</span>
                                    <span class="text-sm font-bold text-[#1a1a1a]">₱${amountPaid.toFixed(2)}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-gray-700">${remainingLabel}</span>
                                    <span class="${(paymentOption === 'full' && !isReadyOrCompleted) ? 'text-xs sm:text-sm' : 'text-lg'} font-black ${remainingBalanceClass} ${waitingStatusEffectClass}">${remainingBalanceText}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    ${data.processed_by_name ? `
                    <div class="flex items-center justify-between px-6 py-3 border-t border-gray-100">
                        <span class="text-[10px] uppercase font-bold tracking-widest text-gray-500">Processed By</span>
                        <span class="text-xs font-bold text-[#1a1a1a]">${data.processed_by_name}</span>
                    </div>` : ''}
                </div>
            `;
        } catch (e) {
            document.getElementById('customerModalBody').innerHTML = `
                <div class="py-12 text-center text-red-500">
                    <span class="material-symbols-outlined text-4xl mb-2">error</span>
                    <p class="text-sm font-medium">Failed to load reservation details.</p>
                </div>
            `;
        }
    }

    function closeCustomerModal() {
        document.getElementById('customerDetailModal').classList.add('hidden');
    }

    // Close on Escape key
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeCustomerModal();
    });
</script>
<?= $this->endSection() ?>
