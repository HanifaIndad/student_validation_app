<!-- Damaged Product Return Modal -->
<div id="damagedReturnModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40" onclick="closeDamagedReturnModal()"></div>

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl px-4">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-amber-500 text-xl">assignment_return</span>
                    </div>
                    <div>
                        <h3 class="text-[#1a1a1a] font-semibold">Damaged Product Return</h3>
                        <p class="text-gray-400 text-xs">Log damaged items without mixing them with sellable stock</p>
                    </div>
                </div>
                <button onclick="closeDamagedReturnModal()" class="text-gray-400 hover:text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="p-6 space-y-5 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 space-y-2">
                        <div class="flex justify-between text-sm gap-3">
                            <span class="text-gray-400">Reference</span>
                            <span id="damagedReturnTransactionRef" class="text-[#1a1a1a] font-medium">-</span>
                        </div>
                        <div class="flex justify-between text-sm gap-3">
                            <span class="text-gray-400">Date</span>
                            <span id="damagedReturnTransactionDate" class="text-[#1a1a1a] font-medium">-</span>
                        </div>
                        <div class="flex justify-between text-sm gap-3">
                            <span class="text-gray-400">Items</span>
                            <span id="damagedReturnTransactionItems" class="text-[#1a1a1a] font-medium">-</span>
                        </div>
                    </div>
                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-4 space-y-2">
                        <div class="flex justify-between text-sm gap-3">
                            <span class="text-amber-700">Transaction Total</span>
                            <span id="damagedReturnTransactionAmount" class="text-amber-700 font-semibold">-</span>
                        </div>
                        <div class="text-xs text-amber-700/80 leading-relaxed">
                            Return action is set to <strong>discard damaged item</strong> automatically for this modal.
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-gray-500 text-xs font-medium mb-2 block">Return Action</label>
                        <div class="w-full bg-amber-50 border border-amber-200 text-amber-700 px-3 py-2.5 rounded-lg text-sm font-semibold shadow-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">delete</span>
                            Discard damaged item (automatic)
                        </div>
                    </div>
                    <div>
                        <label for="damagedReturnNotes" class="text-gray-500 text-xs font-medium mb-2 block">
                            Damage Note <span class="text-red-500">*</span>
                        </label>
                        <select id="damagedReturnNotes" required
                            class="w-full bg-white border border-gray-200 text-[#1a1a1a] px-3 py-2.5 rounded-lg focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/30 transition-all text-sm shadow-sm">
                            <option value="">Select a damage note</option>
                            <option value="Broken bottle">Broken bottle</option>
                            <option value="Cracked cap">Cracked cap</option>
                            <option value="Spilled product">Spilled product</option>
                            <option value="Damaged packaging">Damaged packaging</option>
                            <option value="Expired item">Expired item</option>
                            <option value="Other">Other</option>
                        </select>
                        <input type="text" id="damagedReturnCustomNote"
                            placeholder="Enter custom damage note"
                            class="hidden mt-2 w-full bg-white border border-gray-200 text-[#1a1a1a] px-3 py-2.5 rounded-lg focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400/30 transition-all text-sm shadow-sm" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div>
                            <h4 class="text-sm font-semibold text-[#1a1a1a]">Returned Items</h4>
                            <p class="text-xs text-gray-400">Same products are separated per unit so you can check only damaged unit(s).</p>
                        </div>
                        <span id="damagedReturnItemCount" class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">0 items</span>
                    </div>
                    <div id="damagedReturnItems" class="space-y-3"></div>
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <label class="flex items-start gap-3 cursor-pointer group">
                        <input type="checkbox" id="damagedReturnConfirm"
                            class="mt-1 w-4 h-4 border-gray-300 rounded text-amber-500 focus:ring-amber-400/30">
                        <span class="text-xs text-gray-500 group-hover:text-gray-700 transition-colors">
                            I confirm these items are damaged and should be recorded in the damaged inventory log.
                        </span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50">
                <button onclick="closeDamagedReturnModal()"
                    class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium transition-all">
                    Cancel
                </button>
                <button id="confirmDamagedReturnBtn" onclick="confirmDamagedReturn()"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-amber-500 flex items-center justify-center gap-2"
                    disabled>
                    <span class="material-symbols-outlined text-base">assignment_return</span>
                    Save Damaged Return
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDamagedReturnTransactionId = null;
let currentDamagedReturnItems = [];

function openDamagedReturnModal(transactionId) {
    currentDamagedReturnTransactionId = transactionId;
    currentDamagedReturnItems = [];

    document.getElementById('damagedReturnNotes').value = '';
    document.getElementById('damagedReturnCustomNote').value = '';
    document.getElementById('damagedReturnCustomNote').classList.add('hidden');
    document.getElementById('damagedReturnConfirm').checked = false;
    document.getElementById('confirmDamagedReturnBtn').disabled = true;
    document.getElementById('damagedReturnItems').innerHTML = '<div class="text-center text-gray-400 text-sm py-8">Loading transaction items...</div>';
    document.getElementById('damagedReturnItemCount').textContent = '0 items';

    fetch(`<?= base_url('cashier/transaction/') ?>${transactionId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(resp => resp.json())
    .then(result => {
        if (result.status === 'success' && result.transaction) {
            const transaction = result.transaction;
            currentDamagedReturnItems = Array.isArray(transaction.items) ? transaction.items : [];

            document.getElementById('damagedReturnTransactionRef').textContent = transaction.transaction_ref || '-';
            document.getElementById('damagedReturnTransactionDate').textContent = formatDateTime(transaction.transaction_date);
            document.getElementById('damagedReturnTransactionAmount').textContent = `₱${parseFloat(transaction.total_amount || 0).toFixed(2)}`;
            document.getElementById('damagedReturnTransactionItems').textContent = `${transaction.total_items || 0} item${(transaction.total_items || 0) > 1 ? 's' : ''}`;
            document.getElementById('damagedReturnItems').innerHTML = renderDamagedReturnItems(currentDamagedReturnItems);
            const remainingUnits = currentDamagedReturnItems.reduce((sum, item) => {
                const qty = parseInt(item.remaining_damaged_qty ?? item.quantity ?? 0, 10);
                return sum + (Number.isFinite(qty) && qty > 0 ? qty : 0);
            }, 0);
            document.getElementById('damagedReturnItemCount').textContent = `${remainingUnits} unit${remainingUnits !== 1 ? 's' : ''}`;
            document.getElementById('damagedReturnModal').classList.remove('hidden');
            attachDamagedReturnListeners();
            validateDamagedReturnForm();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not load transaction details',
                confirmButtonColor: '#f59e0b'
            });
        }
    })
    .catch(err => {
        console.error('Error loading damaged return transaction:', err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load transaction details',
            confirmButtonColor: '#f59e0b'
        });
    });
}

function renderDamagedReturnItems(items) {
    if (!items.length) {
        return '<div class="text-center text-gray-400 text-sm py-8 border border-dashed border-gray-200 rounded-xl bg-gray-50">No items found for this transaction.</div>';
    }

    let unitCounter = 0;
    const cards = [];

    items.forEach((item) => {
        const maxQty = parseInt(item.quantity || 0, 10);
        const unitPrice = parseFloat(item.unit_price || 0);
        const lineTotal = parseFloat(item.subtotal ?? ((unitPrice * maxQty) || 0));
        const alreadyDamagedQty = parseInt(item.already_damaged_qty || 0, 10);
        const remainingQtyRaw = parseInt(item.remaining_damaged_qty ?? (maxQty - alreadyDamagedQty) ?? 0, 10);
        const remainingQty = Number.isFinite(remainingQtyRaw) ? Math.max(0, remainingQtyRaw) : 0;
        const safeAlreadyDamagedQty = Number.isFinite(alreadyDamagedQty) ? Math.max(0, alreadyDamagedQty) : 0;

        if (remainingQty <= 0) {
            cards.push(`
                <div class="border border-gray-200 rounded-xl p-5 bg-gray-50 shadow-sm opacity-70" data-return-item="${item.item_id}" data-already-damaged="true">
                    <div class="flex items-start gap-2 mb-2">
                        <span class="material-symbols-outlined text-amber-600 text-base flex-shrink-0 mt-0.5">info</span>
                        <div class="text-sm text-amber-700">
                            <p class="font-semibold">Already fully reported as damage</p>
                            <p class="text-xs opacity-80">${safeAlreadyDamagedQty} out of ${maxQty} unit(s) already logged.</p>
                        </div>
                    </div>
                    <p class="font-semibold text-[#1a1a1a] truncate">${escapeHtml(item.product_name || 'Unknown item')}</p>
                    <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-400">
                        <span>Unit: <strong class="text-gray-600">₱${unitPrice.toFixed(2)}</strong></span>
                        <span>Subtotal: <strong class="text-gray-600">₱${lineTotal.toFixed(2)}</strong></span>
                        <span>Original Qty: <strong class="text-gray-600">${maxQty}</strong></span>
                    </div>
                </div>
            `);
            return;
        }

        for (let unitNo = 1; unitNo <= remainingQty; unitNo += 1) {
            unitCounter += 1;
            const inputId = `damagedQty-${item.item_id}-${unitNo}`;
            cards.push(`
                <div class="border border-gray-200 rounded-xl p-5 bg-white shadow-sm" data-return-item="${item.item_id}">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest">Unit ${unitCounter}</span>
                                <p class="font-semibold text-[#1a1a1a] truncate">${escapeHtml(item.product_name || 'Unknown item')}</p>
                            </div>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-400">
                                <span>Unit Price: <strong class="text-gray-600">₱${unitPrice.toFixed(2)}</strong></span>
                                <span>Line Subtotal: <strong class="text-gray-600">₱${lineTotal.toFixed(2)}</strong></span>
                                <span>Unit Qty: <strong class="text-gray-600">1</strong></span>
                                ${safeAlreadyDamagedQty > 0 ? `<span>Already Damaged: <strong class="text-amber-600">${safeAlreadyDamagedQty}</strong></span>` : ''}
                            </div>
                        </div>

                        <div class="w-full lg:w-60 shrink-0">
                            <label for="${inputId}" class="flex items-center gap-3 w-full bg-white border border-gray-200 cursor-pointer hover:border-amber-400 text-[#1a1a1a] px-3 py-2.5 rounded-lg shadow-sm transition-all">
                                <input type="checkbox"
                                    id="${inputId}"
                                    data-transaction-item-id="${item.item_id}"
                                    data-product-id="${item.product_id}"
                                    class="return-qty-input return-unit-checkbox w-4 h-4 rounded border-gray-300 text-amber-500 focus:ring-amber-400/30" />
                                <span class="text-sm text-gray-600">Mark as damaged</span>
                            </label>
                        </div>
                    </div>
                </div>
            `);
        }
    });

    if (!cards.length) {
        return '<div class="text-center text-gray-400 text-sm py-8 border border-dashed border-gray-200 rounded-xl bg-gray-50">No returnable units left for this transaction.</div>';
    }

    return cards.join('');
}

function formatDateTime(dateStr) {
    if (!dateStr) {
        return '-';
    }

    const date = new Date(dateStr);
    if (Number.isNaN(date.getTime())) {
        return dateStr;
    }

    return date.toLocaleString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function closeDamagedReturnModal() {
    document.getElementById('damagedReturnModal').classList.add('hidden');
    currentDamagedReturnTransactionId = null;
    currentDamagedReturnItems = [];
}

function attachDamagedReturnListeners() {
    document.querySelectorAll('.return-qty-input').forEach(input => {
        input.addEventListener('input', validateDamagedReturnForm);
        input.addEventListener('change', validateDamagedReturnForm);
    });

    document.getElementById('damagedReturnConfirm')?.addEventListener('change', validateDamagedReturnForm);
    document.getElementById('damagedReturnNotes')?.addEventListener('change', function() {
        const customInput = document.getElementById('damagedReturnCustomNote');
        const isOther = this.value === 'Other';

        customInput.classList.toggle('hidden', !isOther);
        customInput.required = isOther;

        if (!isOther) {
            customInput.value = '';
        }

        validateDamagedReturnForm();
    });
    document.getElementById('damagedReturnCustomNote')?.addEventListener('input', validateDamagedReturnForm);
}

function getDamagedReturnSelectedItems() {
    const selectedMap = new Map();

    document.querySelectorAll('.return-unit-checkbox:checked').forEach(input => {
        const transactionItemId = parseInt(input.dataset.transactionItemId || '0', 10);
        const productId = parseInt(input.dataset.productId || '0', 10);

        if (!transactionItemId || !productId) {
            return;
        }

        if (!selectedMap.has(transactionItemId)) {
            selectedMap.set(transactionItemId, {
                transaction_item_id: transactionItemId,
                product_id: productId,
                quantity: 0,
            });
        }

        const entry = selectedMap.get(transactionItemId);
        entry.quantity += 1;
    });

    return Array.from(selectedMap.values()).filter(item => item.quantity > 0);
}

function validateDamagedReturnForm() {
    const confirmed = document.getElementById('damagedReturnConfirm').checked;
    const noteSelect = document.getElementById('damagedReturnNotes').value;
    const customNote = document.getElementById('damagedReturnCustomNote').value.trim();
    const selectedItems = getDamagedReturnSelectedItems();
    const btn = document.getElementById('confirmDamagedReturnBtn');

    let valid = confirmed && selectedItems.length > 0 && noteSelect !== '';

    if (noteSelect === 'Other') {
        valid = valid && customNote !== '';
    }

    btn.disabled = !valid;
}

async function confirmDamagedReturn() {
    const action = 'discard';
    const noteSelect = document.getElementById('damagedReturnNotes').value.trim();
    const customNote = document.getElementById('damagedReturnCustomNote').value.trim();
    const notes = noteSelect === 'Other' ? customNote : noteSelect;
    const selectedItems = getDamagedReturnSelectedItems();

    if (!currentDamagedReturnTransactionId) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Invalid transaction ID',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    if (selectedItems.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Incomplete form',
            text: 'Select at least one damaged item',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    if (!notes) {
        Swal.fire({
            icon: 'warning',
            title: 'Incomplete form',
            text: 'Select or enter a damage note',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    Swal.fire({
        title: 'Processing...',
        text: 'Saving damaged return',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    try {
        const csrfToken = document.cookie.split('; ')
            .find(row => row.startsWith('csrf_cookie_name='))
            ?.split('=')[1] ?? '';

        const formData = new FormData();
        formData.append('transaction_id', currentDamagedReturnTransactionId);
        formData.append('action', action);
        formData.append('notes', notes);
        formData.append('items', JSON.stringify(selectedItems));
        formData.append('<?= csrf_token() ?>', csrfToken);

        const response = await fetch('<?= base_url('cashier/transaction/return-damaged') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const result = await response.json();

        if (result.status === 'success') {
            await Swal.fire({
                icon: 'success',
                title: 'Damaged Return Saved',
                html: `
                    <div class="text-left space-y-2 mt-4 bg-gray-50 border border-gray-100 p-4 rounded-lg">
                        <p class="text-sm"><span class="text-gray-400">Return Ref:</span> <strong class="text-[#1a1a1a]">${result.data.return_ref}</strong></p>
                        <p class="text-sm"><span class="text-gray-400">Transaction:</span> <strong class="text-[#1a1a1a]">${result.data.transaction_ref}</strong></p>
                        <p class="text-sm"><span class="text-gray-400">Action:</span> <strong class="text-[#1a1a1a]">${result.data.action}</strong></p>
                        <p class="text-sm"><span class="text-gray-400">Processed By:</span> <strong class="text-[#1a1a1a]">${result.data.processed_by_name || '-'}</strong></p>
                        <div class="h-px bg-gray-200 my-2"></div>
                        <p class="text-xs text-gray-400">Damaged items were logged separately from sellable stock</p>
                    </div>
                `,
                confirmButtonColor: '#f59e0b'
            });

            closeDamagedReturnModal();

            if (typeof loadTransactions === 'function') {
                loadTransactions();
            } else {
                location.reload();
            }
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Return Failed',
                text: result.message || 'Could not save damaged return',
                confirmButtonColor: '#f59e0b'
            });
        }
    } catch (err) {
        console.error('Damaged return error:', err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to process damaged return. Please try again.',
            confirmButtonColor: '#f59e0b'
        });
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('damagedReturnModal').classList.contains('hidden')) {
        closeDamagedReturnModal();
    }
});
</script>
