<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<?php
    $totalStaff   = count($staffMembers ?? []);
    $activeStaff  = count(array_filter($staffMembers ?? [], fn($s) => ($s['is_active'] ?? 1) == 1));
    $inactiveStaff = $totalStaff - $activeStaff;
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="flex flex-col gap-2">
        <h1 class="text-3xl font-black tracking-tight text-[#1a1a1a] font-display">Staff Management</h1>
        <p class="text-base text-gray-500 border-l-4 border-emerald-500 pl-4 italic">Manage your staff members and their roles at <span class="text-[#1a1a1a] font-semibold">Bisdak Vape Shop</span>.</p>
    </div>
    <button onclick="openAddStaffModal()" class="flex items-center gap-2 bg-emerald-500 text-white px-5 py-2.5 text-xs font-bold tracking-wider uppercase rounded-lg hover:bg-emerald-600 transition-all shadow-sm self-start sm:self-auto">
        <span class="material-symbols-outlined text-base">person_add</span>
        Add New Staff
    </button>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-[#1a1a1a]">groups</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Staff</p>
            <p id="statTotal" class="text-2xl font-black text-[#1a1a1a]"><?= $totalStaff ?></p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-emerald-500">check_circle</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Active</p>
            <p id="statActive" class="text-2xl font-black text-emerald-600"><?= $activeStaff ?></p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl text-red-400">cancel</span>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Inactive</p>
            <p id="statInactive" class="text-2xl font-black text-red-500"><?= $inactiveStaff ?></p>
        </div>
    </div>
</div>

<!-- Staff Table Card -->
<div class="bg-white rounded-xl border border-gray-200 shadow-sm mt-6">
    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-6 border-b border-gray-100">
        <h2 class="text-lg font-bold text-[#1a1a1a]">Staff List</h2>
        <div class="relative">
            <span class="material-symbols-outlined text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 text-lg">search</span>
            <input id="staffSearch" type="text" placeholder="Search staff..."
                class="bg-gray-50 border border-gray-200 text-[#1a1a1a] pl-10 pr-4 py-2 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors w-64">
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Staff</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Hire Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($staffMembers)): ?>
                    <?php foreach ($staffMembers as $staff): ?>
                        <?php
                            $initials = strtoupper(substr($staff['first_name'] ?? '', 0, 1) . substr($staff['last_name'] ?? '', 0, 1));
                            $fullName = esc(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? ''));
                        ?>
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <!-- Staff identity -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-xs font-bold"><?= $initials ?></span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1a1a1a]"><?= $fullName ?></p>
                                        <p class="text-xs text-gray-500 font-mono">CSH-<?= str_pad($staff['id'], 3, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </div>
                            </td>
                            <!-- Contact -->
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700"><?= esc($staff['email']) ?></p>
                                <p class="text-xs text-gray-500 mt-0.5"><?= esc($staff['phone'] ?? 'N/A') ?></p>
                            </td>
                            <!-- Role -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700">
                                    <span class="material-symbols-outlined text-sm">badge</span>
                                    <?= ucfirst($staff['role']) ?>
                                </span>
                            </td>
                            <!-- Hire Date -->
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <?= !empty($staff['hire_date']) ? date('M d, Y', strtotime($staff['hire_date'])) : '<span class="text-gray-400">—</span>' ?>
                            </td>
                            <!-- Status -->
                            <td class="px-6 py-4">
                                <select onchange="updateStatus(<?= $staff['id'] ?>, this.value)" class="bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors cursor-pointer">
                                    <option value="1" <?= ($staff['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= ($staff['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex gap-1 justify-center">
                                    <button onclick="openViewModal(<?= $staff['id'] ?>, '<?= htmlspecialchars($fullName) ?>')" class="p-2 rounded-lg text-gray-400 hover:text-emerald-500 hover:bg-emerald-50 transition-all" title="View">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-5xl text-gray-300 mb-3 block">group_off</span>
                            <p class="text-sm font-semibold text-gray-500">No staff members found</p>
                            <p class="text-xs text-gray-400 mt-1">Click "Add New Staff" to get started.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Staff Modal -->
<div id="addStaffModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl text-emerald-500">person_add</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a]">Add New Staff</h2>
                    <p class="text-xs text-gray-500">Fill in the details below</p>
                </div>
            </div>
            <button onclick="closeAddStaffModal()" class="p-2 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 transition-all">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="addStaffForm" class="p-6 space-y-5">
            <!-- Personal Info Section -->
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">person</span> Personal Information
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-xs font-bold mb-1.5">First Name <span class="text-red-400">*</span></label>
                        <input type="text" name="firstName" autocapitalize="words" oninput="capitalizeWords(this)" class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-lg text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" placeholder="First name" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-xs font-bold mb-1.5">Last Name <span class="text-red-400">*</span></label>
                        <input type="text" name="lastName" autocapitalize="words" oninput="capitalizeWords(this)" class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-lg text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" placeholder="Last name" required>
                    </div>
                </div>
            </div>

            <!-- Account Info Section -->
            <div>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">account_circle</span> Account Details
                </p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-gray-700 text-xs font-bold mb-1.5">Username <span class="text-red-400">*</span></label>
                        <input type="text" name="username" autocapitalize="sentences" oninput="capitalizeFirst(this)" class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-lg text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" placeholder="Username" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-xs font-bold mb-1.5">Email <span class="text-red-400">*</span></label>
                            <input type="email" name="email" class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-lg text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" placeholder="email@example.com" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-xs font-bold mb-1.5">Phone</label>
                            <input type="tel" name="phone" class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-2.5 rounded-lg text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" placeholder="Phone number">
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="role" value="cashier">

            <!-- Actions -->
            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-emerald-500 text-white px-6 py-2.5 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-emerald-600 transition-all">
                    Add Staff
                </button>
                <button type="button" onclick="closeAddStaffModal()" class="flex-1 bg-gray-100 text-gray-600 px-6 py-2.5 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-gray-200 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Staff Modal -->
<div id="viewStaffModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="flex justify-between items-center px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-[#1a1a1a]">Staff Details</h2>
            <button onclick="closeViewModal()" class="p-2 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 transition-all">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <div id="viewStaffContent" class="p-6 space-y-6">
            <!-- Profile Header -->
            <div class="flex items-center gap-4">
                <img id="staffProfilePic" src="" alt="Profile" class="w-20 h-20 rounded-full object-cover border-4 border-emerald-500 flex-shrink-0">
                <div>
                    <h3 id="staffFullName" class="text-xl font-bold text-[#1a1a1a]"></h3>
                    <p id="staffRole" class="text-emerald-500 text-sm font-bold uppercase mt-0.5"></p>
                </div>
            </div>

            <!-- Detail Cards -->
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">First Name</p>
                    <p id="staffFirstName" class="text-sm font-semibold text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Last Name</p>
                    <p id="staffLastName" class="text-sm font-semibold text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Email</p>
                    <p id="staffEmail" class="text-sm text-[#1a1a1a] truncate"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Phone</p>
                    <p id="staffPhone" class="text-sm text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Username</p>
                    <p id="staffUsername" class="text-sm font-mono text-[#1a1a1a]"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Hire Date</p>
                    <p id="staffHireDate" class="text-sm text-[#1a1a1a]"></p>
                </div>
                <div class="col-span-2 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Status</p>
                    <p id="staffStatus" class="text-sm font-bold uppercase"></p>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-gray-100">
            <button type="button" onclick="closeViewModal()" class="w-full bg-gray-100 text-gray-600 px-6 py-2.5 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-gray-200 transition-all">
                Close
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function capitalizeFirst(input) {
        const pos = input.selectionStart;
        input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
        input.setSelectionRange(pos, pos);
    }

    function capitalizeWords(input) {
        const pos = input.selectionStart;
        input.value = input.value.replace(/\b\w/g, c => c.toUpperCase());
        input.setSelectionRange(pos, pos);
    }

    function openAddStaffModal() {
        document.getElementById('addStaffModal').classList.remove('hidden');
        document.getElementById('addStaffModal').classList.add('flex');
        document.getElementById('addStaffForm').reset();
    }

    function closeAddStaffModal() {
        document.getElementById('addStaffModal').classList.add('hidden');
        document.getElementById('addStaffModal').classList.remove('flex');
    }

    // X-CSRF-TOKEN is injected automatically by the global fetch interceptor
    // in app_main.php and rotated after every POST via csrf_token in the response.
    // No manual token handling needed in any fetch call below.

    document.getElementById('addStaffForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        fetch('<?= base_url('admin/staff/save') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonColor: '#10b981'
                    }).then(() => {
                        closeAddStaffModal();
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#10b981'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while adding staff',
                    confirmButtonColor: '#10b981'
                });
            });
    });

    document.getElementById('addStaffModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeAddStaffModal();
    });

    function updateStatus(userId, status) {
        fetch('<?= base_url('admin/staff/updateStatus/') ?>' + userId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    refreshStatCards();
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Status updated successfully',
                        confirmButtonColor: '#10b981',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#10b981'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating status',
                    confirmButtonColor: '#10b981'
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

    function openViewModal(userId, staffName) {
        fetch('<?= base_url('admin/staff/view/') ?>' + userId, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const staff = data.data;
                    const defaultAvatar = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(staff.first_name + ' ' + staff.last_name) + '&size=128&background=10b981&color=fff';
                    const profilePic = staff.profile_image ? '<?= base_url('uploads/profile/') ?>' + staff.profile_image : defaultAvatar;

                    document.getElementById('staffProfilePic').src = profilePic;
                    document.getElementById('staffFullName').textContent = staff.first_name + ' ' + staff.last_name;
                    document.getElementById('staffFirstName').textContent = staff.first_name;
                    document.getElementById('staffLastName').textContent = staff.last_name;
                    document.getElementById('staffEmail').textContent = staff.email;
                    document.getElementById('staffPhone').textContent = staff.phone || 'N/A';
                    document.getElementById('staffUsername').textContent = staff.username || 'N/A';
                    document.getElementById('staffRole').textContent = staff.role;

                    const hireDateEl = document.getElementById('staffHireDate');
                    hireDateEl.textContent = staff.hire_date
                        ? new Date(staff.hire_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
                        : 'N/A';

                    const statusElement = document.getElementById('staffStatus');
                    statusElement.textContent = staff.is_active ? 'Active' : 'Inactive';
                    statusElement.className = 'text-sm font-bold uppercase mt-1 ' + (staff.is_active ? 'text-emerald-500' : 'text-red-500');

                    document.getElementById('viewStaffModal').classList.remove('hidden');
                    document.getElementById('viewStaffModal').classList.add('flex');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#10b981'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while fetching staff details',
                    confirmButtonColor: '#10b981'
                });
            });
    }

    function closeViewModal() {
        document.getElementById('viewStaffModal').classList.add('hidden');
        document.getElementById('viewStaffModal').classList.remove('flex');
    }

    document.getElementById('viewStaffModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeViewModal();
    });

    // Staff search/filter
    (function() {
        const searchInput = document.getElementById('staffSearch');
        const tbody = document.querySelector('table tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        function filterStaff() {
            const term = searchInput.value.toLowerCase().trim();
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = (!term || text.includes(term)) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterStaff);

        const params = new URLSearchParams(window.location.search);
        const search = params.get('search');
        if (search) {
            searchInput.value = search;
            filterStaff();
        }
    })();
</script>

<?= $this->endSection() ?>
