<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<!-- BEGIN: Customer Account Page -->
<section class="py-12 px-4 max-w-4xl mx-auto">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold uppercase tracking-tight">My Account</h1>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Manage your profile and security settings.</p>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-sm"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- ── Sidebar: Avatar ── -->
        <div class="md:col-span-1">
            <div class="border border-gray-200 bg-white p-6 text-center">
                <div class="relative inline-block mb-4">
                    <img id="previewPhoto"
                        src="<?= (!empty($user['profile_image']) && $user['profile_image'] !== 'N/A')
                            ? base_url('uploads/profile/' . esc($user['profile_image']))
                            : 'https://ui-avatars.com/api/?name=' . urlencode(($user['first_name'] ?? 'C') . '+' . ($user['last_name'] ?? 'U')) . '&background=111&color=fff&size=128' ?>"
                        alt="Profile Photo"
                        class="w-28 h-28 rounded-full object-cover border-2 border-gray-200 mx-auto" />
                    <label for="photoInput"
                        class="absolute bottom-0 right-0 bg-black text-white text-[9px] uppercase font-bold px-2 py-1 cursor-pointer hover:bg-gray-800">
                        Edit
                    </label>
                </div>

                <h2 class="text-sm font-bold uppercase"><?= esc(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></h2>
                <p class="text-[11px] text-gray-400 mt-0.5"><?= esc($user['email'] ?? '') ?></p>
                <span class="inline-block mt-2 text-[9px] uppercase font-bold bg-black text-white px-2 py-0.5">
                    <?= esc($user['role'] ?? 'customer') ?>
                </span>

                <!-- Photo Upload Form -->
                <form id="photoForm" class="mt-4">
                    <?= csrf_field() ?>
                    <input type="file" id="photoInput" name="profilePhoto" accept="image/*" class="hidden" />
                    <button type="submit"
                        id="uploadPhotoBtn"
                        class="w-full hidden text-[10px] uppercase font-bold bg-black text-white py-2 mt-2 hover:bg-gray-800 transition">
                        Upload Photo
                    </button>
                </form>
                <p id="photoError" class="text-red-500 text-[10px] mt-1 hidden"></p>
            </div>
        </div>

        <!-- ── Main Content ── -->
        <div class="md:col-span-2 space-y-6">

            <!-- Personal Information -->
            <div class="border border-gray-200 bg-white p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest mb-4 pb-2 border-b border-gray-100">Personal Information</h3>

                <form id="infoForm" class="space-y-4">
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">First Name</label>
                            <input type="text" name="first_name"
                                value="<?= esc($user['first_name'] ?? '') ?>"
                                class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black" />
                            <p class="text-red-500 text-[10px] mt-0.5 hidden" data-error="first_name"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Last Name</label>
                            <input type="text" name="last_name"
                                value="<?= esc($user['last_name'] ?? '') ?>"
                                class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black" />
                            <p class="text-red-500 text-[10px] mt-0.5 hidden" data-error="last_name"></p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Phone</label>
                        <input type="text" name="phone"
                            value="<?= ($user['phone'] ?? 'N/A') === 'N/A' ? '' : esc($user['phone']) ?>"
                            placeholder="e.g. 09xx-xxx-xxxx"
                            class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black" />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Address</label>
                        <textarea name="address" rows="2"
                            class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black resize-none"><?= ($user['address'] ?? 'N/A') === 'N/A' ? '' : esc($user['address']) ?></textarea>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">City</label>
                            <input type="text" name="city"
                                value="<?= ($user['city'] ?? 'N/A') === 'N/A' ? '' : esc($user['city']) ?>"
                                class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black" />
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Postal Code</label>
                            <input type="text" name="postal_code"
                                value="<?= ($user['postal_code'] ?? 'N/A') === 'N/A' ? '' : esc($user['postal_code']) ?>"
                                class="w-full border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:border-black" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="text-[10px] uppercase font-bold bg-black text-white px-6 py-2 hover:bg-gray-800 transition">
                            Save Changes
                        </button>
                        <span id="infoMsg" class="text-[10px] hidden"></span>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="border border-gray-200 bg-white p-6">
                <h3 class="text-xs font-bold uppercase tracking-widest mb-4 pb-2 border-b border-gray-100">Change Password</h3>

                <form id="passwordForm" class="space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Current Password</label>
                        <div class="relative">
                            <input id="customerCurrentPasswordInput" type="password" name="current_password"
                                class="w-full border border-gray-200 px-3 py-2 pr-16 text-sm focus:outline-none focus:border-black" />
                            <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-bold text-gray-500 hover:text-black" data-target="customerCurrentPasswordInput" aria-label="Show password">Show</button>
                        </div>
                        <p class="text-red-500 text-[10px] mt-0.5 hidden" data-error="current_password"></p>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">New Password</label>
                        <div class="relative">
                            <input id="customerNewPasswordInput" type="password" name="new_password"
                                class="w-full border border-gray-200 px-3 py-2 pr-16 text-sm focus:outline-none focus:border-black" />
                            <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-bold text-gray-500 hover:text-black" data-target="customerNewPasswordInput" aria-label="Show password">Show</button>
                        </div>
                        <p class="text-red-500 text-[10px] mt-0.5 hidden" data-error="new_password"></p>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Confirm New Password</label>
                        <div class="relative">
                            <input id="customerConfirmPasswordInput" type="password" name="confirm_password"
                                class="w-full border border-gray-200 px-3 py-2 pr-16 text-sm focus:outline-none focus:border-black" />
                            <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-bold text-gray-500 hover:text-black" data-target="customerConfirmPasswordInput" aria-label="Show password">Show</button>
                        </div>
                        <p class="text-red-500 text-[10px] mt-0.5 hidden" data-error="confirm_password"></p>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                            class="text-[10px] uppercase font-bold bg-black text-white px-6 py-2 hover:bg-gray-800 transition">
                            Update Password
                        </button>
                        <span id="pwMsg" class="text-[10px] hidden"></span>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>
<!-- END: Customer Account Page -->

<script>
const BASE_URL = '<?= base_url() ?>';
const CSRF_NAME = '<?= csrf_token() ?>';

// ── Profile photo preview & upload ──
const photoInput   = document.getElementById('photoInput');
const uploadBtn    = document.getElementById('uploadPhotoBtn');
const previewPhoto = document.getElementById('previewPhoto');
const photoError   = document.getElementById('photoError');

photoInput.addEventListener('change', function () {
    if (!this.files.length) return;
    const file = this.files[0];
    const allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!allowed.includes(file.type)) {
        photoError.textContent = 'Only JPG, PNG and GIF are allowed.';
        photoError.classList.remove('hidden');
        return;
    }
    if (file.size > 2048000) {
        photoError.textContent = 'File size must be under 2MB.';
        photoError.classList.remove('hidden');
        return;
    }
    photoError.classList.add('hidden');
    previewPhoto.src = URL.createObjectURL(file);
    uploadBtn.classList.remove('hidden');
});

document.getElementById('photoForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const res = await fetch(`${BASE_URL}customer/account/update-photo`, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData,
    });
    const json = await res.json();
    updateCsrf(json.csrf_token);
    if (json.success) {
        uploadBtn.classList.add('hidden');
        photoError.classList.add('hidden');
    } else {
        photoError.textContent = json.message || 'Upload failed.';
        photoError.classList.remove('hidden');
    }
});

// ── Personal info form ──
document.getElementById('infoForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearErrors('infoForm');
    const infoMsg = document.getElementById('infoMsg');
    const formData = new FormData(this);
    const res = await fetch(`${BASE_URL}customer/account/update-info`, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData,
    });
    const json = await res.json();
    updateCsrf(json.csrf_token);
    if (json.success) {
        infoMsg.textContent = json.message;
        infoMsg.className = 'text-[10px] text-green-600';
        infoMsg.classList.remove('hidden');
        setTimeout(() => infoMsg.classList.add('hidden'), 3000);
    } else {
        if (json.errors) showErrors(json.errors);
        if (json.message) {
            infoMsg.textContent = json.message;
            infoMsg.className = 'text-[10px] text-red-500';
            infoMsg.classList.remove('hidden');
        }
    }
});

// ── Change password form ──
document.getElementById('passwordForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearErrors('passwordForm');
    const pwMsg = document.getElementById('pwMsg');
    const formData = new FormData(this);
    const res = await fetch(`${BASE_URL}customer/account/change-password`, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData,
    });
    const json = await res.json();
    updateCsrf(json.csrf_token);
    if (json.success) {
        this.reset();
        pwMsg.textContent = json.message;
        pwMsg.className = 'text-[10px] text-green-600';
        pwMsg.classList.remove('hidden');
        setTimeout(() => pwMsg.classList.add('hidden'), 3000);
    } else {
        if (json.errors) showErrors(json.errors);
        if (json.message) {
            pwMsg.textContent = json.message;
            pwMsg.className = 'text-[10px] text-red-500';
            pwMsg.classList.remove('hidden');
        }
    }
});

// ── Helpers ──
function updateCsrf(token) {
    if (!token) return;
    document.querySelectorAll(`input[name="${CSRF_NAME}"]`).forEach(el => el.value = token);
}

function clearErrors(formId) {
    document.querySelectorAll(`#${formId} [data-error]`).forEach(el => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function showErrors(errors) {
    Object.entries(errors).forEach(([field, msg]) => {
        const el = document.querySelector(`[data-error="${field}"]`);
        if (el) {
            el.textContent = msg;
            el.classList.remove('hidden');
        }
    });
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
</script>

<?= $this->endSection() ?>
