<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<?php
    $totalCustomers   = count($customers ?? []);
    $activeCustomers  = count(array_filter($customers ?? [], fn($c) => ($c['is_active'] ?? 1) == 1));
    $inactiveCustomers = $totalCustomers - $activeCustomers;
?>

<!-- Page Header -->
<div class="flex flex-col gap-2">
    <h1 class="text-3xl font-black tracking-tight text-[#1a1a1a] font-display">Customer Management</h1>
    <p class="text-base text-gray-500 border-l-4 border-emerald-500 pl-4 italic">Manage registered customers at <span class="text-[#1a1a1a] font-semibold">Bisdak Vape Shop</span>.</p>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-[#1a1a1a]">group</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Customers</p>
            <p id="statTotal" class="text-2xl font-black text-[#1a1a1a]"><?= $totalCustomers ?></p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-emerald-500">check_circle</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Active</p>
            <p id="statActive" class="text-2xl font-black text-emerald-600"><?= $activeCustomers ?></p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-red-400">cancel</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Inactive</p>
            <p id="statInactive" class="text-2xl font-black text-red-500"><?= $inactiveCustomers ?></p>
        </div>
    </div>
</div>

<!-- Customer Table Card -->
<div class="bg-white rounded-xl border border-gray-200 shadow-sm mt-6">
    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-6 border-b border-gray-100">
        <h2 class="text-lg font-bold text-[#1a1a1a]">Customer List</h2>
        <div class="relative">
            <span class="material-symbols-outlined text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 text-lg">search</span>
            <input id="customerSearch" type="text" placeholder="Search customers..."
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] pl-10 pr-4 py-2 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors w-64">
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Joined Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <?php
                            $initials = strtoupper(substr($customer['first_name'] ?? '', 0, 1) . substr($customer['last_name'] ?? '', 0, 1));
                            $fullName = esc(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? ''));
                        ?>
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <!-- Customer identity -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-xs font-bold"><?= $initials ?></span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1a1a1a]"><?= $fullName ?></p>
                                        <p class="text-xs text-gray-500 font-mono">CUS-<?= str_pad($customer['id'], 3, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </div>
                            </td>
                            <!-- Contact -->
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700"><?= esc($customer['email']) ?></p>
                                <p class="text-xs text-gray-500 mt-0.5"><?= esc($customer['phone'] ?? 'N/A') ?></p>
                            </td>
                            <!-- Joined Date -->
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <?= date('M d, Y', strtotime($customer['created_at'])) ?>
                            </td>
                            <!-- Status -->
                            <td class="px-6 py-4">
                                <select onchange="updateStatus(<?= $customer['id'] ?>, this.value)" class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors cursor-pointer">
                                    <option value="1" <?= $customer['is_active'] == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $customer['is_active'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex gap-1 justify-center">
                                    <button onclick="openViewModal(<?= $customer['id'] ?>, '<?= htmlspecialchars($fullName) ?>')" class="p-2 rounded-lg text-gray-400 hover:text-emerald-500 hover:bg-emerald-50 transition-all" title="View Details">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-5xl text-gray-300 mb-3 block">person_off</span>
                            <p class="text-sm font-semibold text-gray-500">No customers registered yet</p>
                            <p class="text-xs text-gray-400 mt-1">Customers will appear here once they sign up.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Customer Modal -->
<div id="viewCustomerModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-[#1a1a1a]">Customer Details</h2>
            <button onclick="closeViewModal()" class="p-2 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 transition-all">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <div id="viewCustomerContent" class="p-6 space-y-6">
            <!-- Profile Header -->
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-3xl text-white">person</span>
                </div>
                <div>
                    <h3 id="customerName" class="text-xl font-bold text-[#1a1a1a]"></h3>
                    <p id="customerEmail" class="text-sm text-gray-500 mt-0.5"></p>
                </div>
            </div>

            <!-- Detail Cards -->
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Customer ID</p>
                    <p id="customerId" class="text-sm font-semibold font-mono text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Phone</p>
                    <p id="customerPhone" class="text-sm text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Status</p>
                    <p id="customerStatus" class="text-sm font-semibold text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Joined Date</p>
                    <p id="customerJoinedDate" class="text-sm text-[#1a1a1a]"></p>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-gray-100">
            <button onclick="closeViewModal()" class="w-full bg-gray-100 text-gray-600 px-6 py-2.5 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-gray-200 transition-all">
                Close
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openViewModal(userId, userName) {
    fetch(`<?= base_url('admin/customer/view/') ?>${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const customer = data.data;
                document.getElementById('customerName').textContent = `${customer.first_name || ''} ${customer.last_name || ''}`;
                document.getElementById('customerEmail').textContent = customer.email;
                document.getElementById('customerId').textContent = `#CUS-${String(customer.id).padStart(4, '0')}`;
                document.getElementById('customerPhone').textContent = customer.phone || 'N/A';
                document.getElementById('customerStatus').textContent = customer.is_active == 1 ? 'Active' : 'Inactive';
                document.getElementById('customerJoinedDate').textContent = new Date(customer.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                
                document.getElementById('viewCustomerModal').classList.remove('hidden');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load customer details'
            });
        });
}

function closeViewModal() {
    document.getElementById('viewCustomerModal').classList.add('hidden');
}

function updateStatus(userId, status) {
    const formData = new FormData();
    formData.append('status', status);

    fetch(`<?= base_url('admin/customer/updateStatus/') ?>${userId}`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            refreshStatCards();
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to update status'
        });
    });
}

function refreshStatCards() {
    const selects = document.querySelectorAll('table tbody select');
    let active = 0, inactive = 0;
    selects.forEach(s => { if (s.value === '1') active++; else inactive++; });
    document.getElementById('statTotal').textContent = selects.length;
    document.getElementById('statActive').textContent = active;
    document.getElementById('statInactive').textContent = inactive;
}

// Customer search/filter
(function() {
    const searchInput = document.getElementById('customerSearch');
    const tbody = document.querySelector('table tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    function filterCustomers() {
        const term = searchInput.value.toLowerCase().trim();
        let visible = 0;
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const match = !term || text.includes(term);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
    }

    searchInput.addEventListener('input', filterCustomers);

    // Auto-fill from URL param
    const params = new URLSearchParams(window.location.search);
    const search = params.get('search');
    if (search) {
        searchInput.value = search;
        filterCustomers();
    }
})();
</script>
<?= $this->endSection() ?>