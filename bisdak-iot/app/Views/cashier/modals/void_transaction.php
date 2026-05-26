<!-- Void Transaction Modal -->
<div id="voidTransactionModal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/40" onclick="closeVoidModal()"></div>

    <!-- Modal Panel -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-500 text-xl">block</span>
                    </div>
                    <div>
                        <h3 class="text-[#1a1a1a] font-semibold">Void Transaction</h3>
                        <p class="text-gray-400 text-xs">This action will permanently cancel the transaction</p>
                    </div>
                </div>
                <button onclick="closeVoidModal()" class="text-gray-400 hover:text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-5">

                <!-- Transaction Info -->
                <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Reference</span>
                        <span id="voidTransactionRef" class="text-[#1a1a1a] font-medium">-</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Date</span>
                        <span id="voidTransactionDate" class="text-[#1a1a1a] font-medium">-</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Amount</span>
                        <span id="voidTransactionAmount" class="text-emerald-600 font-semibold">-</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Items</span>
                        <span id="voidTransactionItems" class="text-[#1a1a1a] font-medium">-</span>
                    </div>
                </div>

                <!-- Warning -->
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                    <div class="flex gap-3">
                        <span class="material-symbols-outlined text-amber-500 flex-shrink-0">warning</span>
                        <div class="text-xs text-amber-700 space-y-1">
                            <p class="font-medium">Warning: This action cannot be undone</p>
                            <ul class="list-disc list-inside space-y-0.5 text-amber-600">
                                <li>Transaction will be marked as voided</li>
                                <li>Stock will <strong>not</strong> be restored (items are damage products)</li>
                                <li>This action will be logged</li>
                            </ul>
                        </div>
                    </div>
                </div>


                <!-- Reason for Voiding -->
                <div>
                    <label for="voidNotes" class="text-gray-500 text-xs font-medium mb-2 block">
                        Reason for Voiding <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="voidNotes"
                        required
                        class="w-full bg-white border border-gray-200 text-[#1a1a1a] px-3 py-2.5 rounded-lg focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-400/30 transition-all text-sm shadow-sm">
                        <option value="">Select reason</option>
                        <option value="Wrong item scanned">Wrong item scanned</option>
                        <option value="Customer changed mind">Customer changed mind</option>
                        <option value="Duplicate transaction">Duplicate transaction</option>
                        <option value="Payment error">Payment error</option>
                        <option value="Price discrepancy">Price discrepancy</option>
                        <option value="System error">System error</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Confirmation -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <label class="flex items-start gap-3 cursor-pointer group">
                        <input 
                            type="checkbox" 
                            id="voidConfirm"
                            class="mt-1 w-4 h-4 border-gray-300 rounded text-red-500 focus:ring-red-400/30">
                        <span class="text-xs text-gray-500 group-hover:text-gray-700 transition-colors">
                            I understand this action is permanent and will void the transaction and create an audit record. Stock will not be restored.
                        </span>
                    </label>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="flex items-center gap-3 px-6 py-4 border-t border-gray-100 bg-gray-50">
                <button
                    onclick="closeVoidModal()"
                    class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium transition-all">
                    Cancel
                </button>
                <button
                    id="confirmVoidBtn"
                    onclick="confirmVoidTransaction()"
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-red-500 flex items-center justify-center gap-2"
                    disabled>
                    <span class="material-symbols-outlined text-base">block</span>
                    Void Transaction
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentVoidTransactionId = null;

/**
 * Open void modal for a transaction
 */
function openVoidModal(transactionId) {
    currentVoidTransactionId = transactionId;
    
    // Reset form
    document.getElementById('voidNotes').value = '';
    document.getElementById('voidConfirm').checked = false;
    document.getElementById('confirmVoidBtn').disabled = true;
    document.getElementById('confirmVoidBtn').disabled = true;
    
    // Fetch transaction details
    fetch(`<?= base_url('cashier/transaction/') ?>${transactionId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(resp => resp.json())
    .then(result => {
        if (result.status === 'success' && result.transaction) {
            const t = result.transaction;
            document.getElementById('voidTransactionRef').textContent = t.transaction_ref;
            document.getElementById('voidTransactionDate').textContent = formatDateTime(t.transaction_date);
            document.getElementById('voidTransactionAmount').textContent = `₱${parseFloat(t.total_amount).toFixed(2)}`;
            document.getElementById('voidTransactionItems').textContent = `${t.total_items} item${t.total_items > 1 ? 's' : ''}`;
            
            document.getElementById('voidTransactionModal').classList.remove('hidden');
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not load transaction details',
                confirmButtonColor: '#10b981'
            });
        }
    })
    .catch(err => {
        console.error('Error loading transaction:', err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load transaction details',
            confirmButtonColor: '#10b981'
        });
    });
}

/**
 * Close void modal
 */
function closeVoidModal() {
    document.getElementById('voidTransactionModal').classList.add('hidden');
    currentVoidTransactionId = null;
}

/**
 * Enable/disable void button based on form validation
 */
function validateVoidForm() {
    const confirmed = document.getElementById('voidConfirm').checked;
    const notes = document.getElementById('voidNotes').value;
    const btn = document.getElementById('confirmVoidBtn');
    btn.disabled = !(confirmed && notes !== '');
}

// Attach event listeners
document.getElementById('voidConfirm')?.addEventListener('change', validateVoidForm);
document.getElementById('voidNotes')?.addEventListener('change', validateVoidForm);

/**
 * Confirm and process void transaction
 */
async function confirmVoidTransaction() {
    const notes = document.getElementById('voidNotes').value.trim();
    
    if (!currentVoidTransactionId) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Invalid transaction ID',
            confirmButtonColor: '#10b981'
        });
        return;
    }
    
    // Show processing
    Swal.fire({
        title: 'Processing...',
        text: 'Voiding transaction',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    try {
        // Read the CSRF token fresh from the cookie (avoids stale token after AJAX GETs)
        const csrfToken = document.cookie.split('; ')
            .find(row => row.startsWith('csrf_cookie_name='))
            ?.split('=')[1] ?? '';

        const formData = new FormData();
        formData.append('transaction_id', currentVoidTransactionId);
        formData.append('notes', notes);
        formData.append('<?= csrf_token() ?>', csrfToken);
        
        const resp = await fetch('<?= base_url('cashier/transaction/void') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await resp.json();
        
        if (result.status === 'success') {
            await Swal.fire({
                icon: 'success',
                title: 'Transaction Voided',
                html: `
                    <div class="text-left space-y-2 mt-4 bg-gray-50 border border-gray-100 p-4 rounded-lg">
                        <p class="text-sm"><span class="text-gray-400">Reference:</span> <strong class="text-[#1a1a1a]">${result.data.transaction_ref}</strong></p>
                        <p class="text-sm"><span class="text-gray-400">Voided By:</span> <strong class="text-[#1a1a1a]">${result.data.voided_by_name || '-'}</strong></p>
                        <p class="text-sm"><span class="text-gray-400">Voided At:</span> <strong class="text-[#1a1a1a]">${formatDateTime(result.data.voided_at)}</strong></p>
                        <div class="h-px bg-gray-200 my-2"></div>
                        <p class="text-xs text-gray-400">Transaction has been cancelled and logged</p>
                    </div>
                `,
                confirmButtonColor: '#10b981'
            });
            
            closeVoidModal();
            
            // Reload transactions list if function exists
            if (typeof loadTransactions === 'function') {
                loadTransactions();
            } else {
                location.reload();
            }
            
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Void Failed',
                text: result.message || 'Could not void transaction',
                confirmButtonColor: '#10b981'
            });
        }
        
    } catch (err) {
        console.error('Void transaction error:', err);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to void transaction. Please try again.',
            confirmButtonColor: '#10b981'
        });
    }
}

/**
 * Format date time
 */
function formatDateTime(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('voidTransactionModal').classList.contains('hidden')) {
        closeVoidModal();
    }
});
</script>
