<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<?php
    $profileImage = !empty($user['profile_image'])
        ? base_url('uploads/profile/' . $user['profile_image'])
        : 'https://ui-avatars.com/api/?name=' . urlencode(session()->get('full_name')) . '&size=128&background=1a1a1a&color=fff';

    $profileRole = (string) session()->get('role');
    $showContactFields = in_array($profileRole, ['cashier', 'customer'], true);
?>

<div class="flex flex-col gap-6">
    <!-- Page Header -->
    <div>
        <h1 class="text-3xl font-black tracking-tight text-[#1a1a1a] font-display">Profile Settings</h1>
        <p class="text-sm text-gray-500 mt-1 border-l-4 border-emerald-500 pl-4 italic">Manage your account information and security preferences.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ── Left: Avatar card ── -->
        <div class="lg:col-span-1">
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 flex flex-col items-center text-center">

                <!-- Avatar -->
                <div class="relative group mb-4">
                    <div id="profilePhotoPreview"
                         class="h-28 w-28 rounded-full bg-cover bg-center border-4 border-emerald-500 shadow-md"
                         style='background-image: url("<?= $profileImage ?>");'></div>
                    <label for="profilePhotoInput"
                           class="absolute inset-0 flex items-center justify-center rounded-full bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                        <span class="material-symbols-outlined text-white text-2xl">photo_camera</span>
                        <input type="file" id="profilePhotoInput" accept="image/*" class="hidden">
                    </label>
                </div>

                <h2 class="text-xl font-extrabold text-[#1a1a1a]"><?= esc(session()->get('full_name')) ?></h2>
                <span class="mt-1 inline-block px-3 py-0.5 bg-emerald-100 text-emerald-700 text-[11px] font-bold uppercase tracking-wider rounded-full">
                    <?= esc(session()->get('role')) ?>
                </span>

                <label for="profilePhotoInput"
                       class="mt-5 w-full flex items-center justify-center gap-2 px-4 py-2 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-gray-500 text-sm">photo_camera</span>
                    <span class="text-xs font-bold text-gray-600 uppercase">Change Photo</span>
                </label>

                <div id="photoUploadStatus" class="hidden mt-3 w-full">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-emerald-500"></div>
                        <span>Uploading…</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right: Info + Security ── -->
        <div class="lg:col-span-2 flex flex-col gap-6">

            <!-- Account Information -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-bold text-[#1a1a1a] uppercase tracking-wide">Account Information</h3>
                    <button onclick="openEditProfileModal()"
                            class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg text-emerald-700 transition-colors">
                        <span class="material-symbols-outlined text-sm">edit</span>
                        <span class="text-xs font-bold uppercase">Edit</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- First Name -->
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">First Name</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['first_name'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <!-- Last Name -->
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Last Name</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['last_name'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <!-- Username -->
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Username</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['username'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <!-- Email -->
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Email Address</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['email'] ?? session()->get('email') ?? 'Not set') ?></p>
                        </div>
                    </div>
                    <?php if ($showContactFields): ?>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Contact Number</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['phone'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Address</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc($user['address'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <!-- Role -->
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Role</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <p class="text-sm font-semibold text-[#1a1a1a] capitalize"><?= esc(session()->get('role')) ?></p>
                        </div>
                    </div>
                    <!-- Status -->
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Account Status</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-2.5">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                                <p class="text-sm font-semibold text-emerald-600">Active</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
                <h3 class="text-base font-bold text-[#1a1a1a] uppercase tracking-wide mb-5">Security</h3>
                <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-100 rounded-lg">
                    <div>
                        <p class="text-sm font-bold text-[#1a1a1a]">Password</p>
                        <p class="text-xs text-gray-400 mt-0.5">Keep your account secure with a strong password</p>
                    </div>
                    <button onclick="openChangePasswordModal()"
                            class="flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-gray-100 border border-gray-200 rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-gray-500 text-sm">lock</span>
                        <span class="text-xs font-bold text-gray-600 uppercase">Change</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ══ Edit Profile Modal ══ -->
<div id="editProfileModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white border border-gray-200 rounded-xl shadow-2xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-extrabold text-[#1a1a1a]">Edit Profile</h2>
            <button onclick="closeEditProfileModal()" class="text-gray-400 hover:text-black transition-colors">
                <span class="material-symbols-outlined text-2xl">close</span>
            </button>
        </div>

        <form id="editProfileForm" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">First Name *</label>
                    <input type="text" name="firstName" value="<?= esc($user['first_name'] ?? '') ?>"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required>
                </div>
                <div>
                    <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Last Name *</label>
                    <input type="text" name="lastName" value="<?= esc($user['last_name'] ?? '') ?>"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Email *</label>
                    <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required>
                </div>
                <?php if ($showContactFields): ?>
                <div>
                    <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Contact Number</label>
                    <input type="text" name="phone" value="<?= esc($user['phone'] ?? '') ?>"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                           maxlength="20" placeholder="e.g. 09123456789">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Address</label>
                    <textarea name="address" rows="3"
                              class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                              maxlength="500" placeholder="Enter your address"><?= esc($user['address'] ?? '') ?></textarea>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-lg font-bold text-sm uppercase tracking-wide transition-colors">
                    Save Changes
                </button>
                <button type="button" onclick="closeEditProfileModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-bold text-sm uppercase tracking-wide transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══ Change Password Modal ══ -->
<div id="changePasswordModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white border border-gray-200 rounded-xl shadow-2xl p-8 max-w-md w-full">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-extrabold text-[#1a1a1a]">Change Password</h2>
            <button onclick="closeChangePasswordModal()" class="text-gray-400 hover:text-black transition-colors">
                <span class="material-symbols-outlined text-2xl">close</span>
            </button>
        </div>

        <form id="changePasswordForm" class="space-y-4">
            <div>
                <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Current Password *</label>
                <div class="relative">
                    <input id="currentPasswordInput" type="password" name="currentPassword"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 pr-16 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required>
                    <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-500 hover:text-emerald-600" data-target="currentPasswordInput" aria-label="Show password">Show</button>
                </div>
            </div>
            <div>
                <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">New Password *</label>
                <div class="relative">
                    <input id="newPasswordInput" type="password" name="newPassword"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 pr-16 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required minlength="6">
                    <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-500 hover:text-emerald-600" data-target="newPasswordInput" aria-label="Show password">Show</button>
                </div>
            </div>
            <div>
                <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-1.5">Confirm New Password *</label>
                <div class="relative">
                    <input id="confirmPasswordInput" type="password" name="confirmPassword"
                           class="w-full bg-gray-50 border border-gray-300 text-[#1a1a1a] px-4 py-2.5 pr-16 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors" required minlength="6">
                    <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-500 hover:text-emerald-600" data-target="confirmPasswordInput" aria-label="Show password">Show</button>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-lg font-bold text-sm uppercase tracking-wide transition-colors">
                    Change Password
                </button>
                <button type="button" onclick="closeChangePasswordModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-bold text-sm uppercase tracking-wide transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const SWAL_COLOR = '#10b981';

    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    // Close on backdrop click
    ['editProfileModal', 'changePasswordModal'].forEach(id => {
        document.getElementById(id)?.addEventListener('click', function(e) {
            if (e.target === this) closeModal(id);
        });
    });

    function openEditProfileModal()    { openModal('editProfileModal'); }
    function closeEditProfileModal()   { closeModal('editProfileModal'); }
    function openChangePasswordModal() { openModal('changePasswordModal'); }
    function closeChangePasswordModal() {
        closeModal('changePasswordModal');
        document.getElementById('changePasswordForm').reset();
    }

    document.querySelectorAll('.password-toggle-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target || '');
            if (!input) return;

            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            this.textContent = reveal ? 'Hide' : 'Show';
            this.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
        });
    });

    // ── Profile Photo Upload ──
    document.getElementById('profilePhotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const status = document.getElementById('photoUploadStatus');
        status.classList.remove('hidden');

        const formData = new FormData();
        formData.append('profilePhoto', file);

        fetch('<?= base_url('profile/updatePhoto') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            status.classList.add('hidden');
            if (data.success) {
                const src = '<?= base_url('uploads/profile/') ?>' + data.filename + '?t=' + Date.now();
                document.getElementById('profilePhotoPreview').style.backgroundImage = `url("${src}")`;
                document.getElementById('profilePhotoInput').value = '';
                Swal.fire({ icon: 'success', title: 'Photo Updated', text: data.message, confirmButtonColor: SWAL_COLOR });
            } else {
                Swal.fire({ icon: 'error', title: 'Upload Failed', text: data.message, confirmButtonColor: SWAL_COLOR });
            }
        })
        .catch(() => {
            status.classList.add('hidden');
            Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred while uploading photo', confirmButtonColor: SWAL_COLOR });
        });
    });

    // ── Edit Profile Form ──
    document.getElementById('editProfileForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(this));

        fetch('<?= base_url('profile/updateInfo') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams(data)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Profile Updated', text: data.message, confirmButtonColor: SWAL_COLOR })
                    .then(() => { closeEditProfileModal(); location.reload(); });
            } else {
                Swal.fire({ icon: 'error', title: 'Update Failed', text: data.message, confirmButtonColor: SWAL_COLOR });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred while updating profile', confirmButtonColor: SWAL_COLOR }));
    });

    // ── Change Password Form ──
    document.getElementById('changePasswordForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(this));

        if (data.newPassword !== data.confirmPassword) {
            Swal.fire({ icon: 'warning', title: 'Password Mismatch', text: 'New password and confirm password do not match', confirmButtonColor: SWAL_COLOR });
            return;
        }

        fetch('<?= base_url('profile/changePassword') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams(data)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Password Changed', text: data.message, confirmButtonColor: SWAL_COLOR })
                    .then(() => closeChangePasswordModal());
            } else {
                Swal.fire({ icon: 'error', title: 'Failed', text: data.message, confirmButtonColor: SWAL_COLOR });
            }
        })
        .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred while changing password', confirmButtonColor: SWAL_COLOR }));
    });
</script>

<?= $this->endSection() ?>