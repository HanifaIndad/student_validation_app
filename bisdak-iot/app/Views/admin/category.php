<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<style>
    main, #sidebar { transition: filter 0.2s ease; }
    main.page-blurred, #sidebar.page-blurred { filter: blur(6px); pointer-events: none; user-select: none; }
    .category-table-loading { opacity: 0.5; pointer-events: none; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .category-table-loaded { animation: fadeIn 0.3s ease-in; }
</style>

<div class="flex flex-col gap-2">
    <h1 class="text-3xl font-black tracking-tight text-[#1a1a1a] font-display">Categories</h1>
    <p class="text-base text-gray-500 border-l-4 border-emerald-500 pl-4 italic">Manage product categories at <span class="text-[#1a1a1a] font-semibold">Bisdak Vape Shop</span>.</p>
</div>

<div class="bg-white p-8 rounded-xl border border-gray-200 shadow-sm mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold tracking-wide text-[#1a1a1a]">Product Category Management</h2>
        <button onclick="openAddModal()" class="flex items-center justify-center gap-1.5 bg-emerald-500 text-white px-5 py-2.5 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-emerald-600 transition-all">
            <span class="material-symbols-outlined text-sm">add</span>
            Add Category
        </button>
    </div>

    <!-- Category Table -->
    <div id="categoryTableContainer" class="overflow-x-auto rounded-lg border border-gray-200 category-table-loading">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Image</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Category Name</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Slug</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Items</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider">Created At</th>
                    <th class="px-5 py-4 text-xs font-bold text-gray-600 uppercase tracking-wider text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr id="loadingRow">
                    <td colspan="7" class="py-16 text-center text-gray-300">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm">Loading categories…</span>
                        </div>
                    </td>
                </tr>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <tr class="hover:bg-gray-50 transition-colors category-row" style="display: none;">
                            <td class="px-5 py-4 font-mono text-sm font-bold text-gray-700">#C<?= str_pad($category['category_id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-5 py-4">
                                <?php if (!empty($category['category_image'])): ?>
                                    <img src="<?= base_url('uploads/categories/' . esc($category['category_image'])) ?>"
                                        alt="<?= esc($category['category_name']) ?>"
                                        class="w-14 h-14 object-cover rounded-lg border border-gray-200" />
                                <?php else: ?>
                                    <div class="w-14 h-14 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-gray-300 text-xl">image</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-base font-bold text-[#1a1a1a] uppercase"><?= esc($category['category_name']) ?></span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-sm text-gray-600 font-mono bg-gray-100 px-2.5 py-1 rounded-full"><?= esc($category['category_slug']) ?></span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="bg-emerald-50 text-emerald-700 text-sm font-bold px-2.5 py-1 rounded-full">
                                    <?= ($itemCounts[$category['category_id']] ?? 0) ?> Items
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-700"><?= date('M d, Y', strtotime($category['created_at'])) ?></td>
                            <td class="px-5 py-4 text-center">
                                <button onclick="openEditModal(
                                    <?= $category['category_id'] ?>,
                                    '<?= esc($category['category_name'], 'js') ?>',
                                    '<?= esc($category['category_slug'], 'js') ?>'
                                )" class="text-gray-400 hover:text-emerald-500 transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-xl">edit</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class="category-row" style="display: none;">
                        <td colspan="7" class="px-5 py-16 text-center">
                            <span class="material-symbols-outlined text-gray-300 text-6xl block mb-3">category</span>
                            <p class="text-gray-500 text-base mb-2">No categories found</p>
                            <button onclick="openAddModal()" class="text-emerald-500 hover:text-emerald-600 text-sm font-semibold hover:underline">Add one now</button>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Category Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black/30 z-50 hidden flex items-center justify-center">
    <div class="bg-white border border-gray-200 rounded-xl shadow-xl p-8 max-w-lg w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h2 id="modalTitle" class="text-xl font-bold text-[#1a1a1a]">Add Category</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-[#1a1a1a] transition-colors">
                <span class="material-symbols-outlined text-2xl">close</span>
            </button>
        </div>

        <form id="categoryForm" class="space-y-4" enctype="multipart/form-data">
            <input type="hidden" id="categoryId">
            <input type="hidden" id="csrfHash" value="<?= csrf_hash() ?>">

            <!-- Category Name -->
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Category Name *</label>
                <input type="text" id="categoryName" required
                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-4 py-3 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                    placeholder="e.g. Pod Kits"
                    oninput="autoSlug()" />
            </div>

            <!-- Slug -->
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">
                    Slug <span class="text-gray-500 normal-case font-normal">(auto-generated, editable)</span>
                </label>
                <input type="text" id="categorySlug"
                    class="w-full bg-gray-50 border border-gray-200 text-gray-800 font-mono px-4 py-3 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                    placeholder="e.g. pod-kits" />
            </div>

            <!-- Category Image -->
            <div>
                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Category Image</label>
                <input type="file" id="categoryImage" accept="image/*"
                    class="w-full bg-gray-50 border border-gray-200 text-gray-800 px-4 py-3 rounded-lg focus:border-emerald-500 focus:outline-none transition-colors file:mr-4 file:py-1 file:px-3 file:border-0 file:bg-emerald-50 file:text-emerald-600 file:text-xs file:font-bold file:uppercase file:rounded-full cursor-pointer" />
                <p class="text-gray-400 text-xs mt-1">Leave blank to keep existing image.</p>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="saveCategory()" class="flex-1 bg-emerald-500 text-white px-6 py-3 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-emerald-600 transition-all">
                    Save Category
                </button>
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-100 border border-gray-200 text-gray-600 px-6 py-3 font-bold text-xs uppercase tracking-wider rounded-lg hover:bg-gray-200 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const $ = id => document.getElementById(id);
    const modal      = $('categoryModal');
    const csrfInput  = $('csrfHash');
    const mainEl     = document.querySelector('main');
    const sidebarEl  = $('sidebar');

    function autoSlug() {
        $('categorySlug').value = $('categoryName').value
            .toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    // ── Modal helpers ────────────────────────────────────────────────────
    function toggleModal(show) {
        modal.classList.toggle('hidden', !show);
        modal.classList.toggle('flex', show);
        mainEl.classList.toggle('page-blurred', show);
        sidebarEl.classList.toggle('page-blurred', show);
    }

    function openAddModal() {
        $('modalTitle').textContent = 'Add Category';
        $('categoryId').value = '';
        $('categoryName').value = '';
        $('categorySlug').value = '';
        $('categoryImage').value = '';
        toggleModal(true);
    }

    function openEditModal(id, name, slug) {
        $('modalTitle').textContent = 'Edit Category';
        $('categoryId').value = id;
        $('categoryName').value = name;
        $('categorySlug').value = slug;
        $('categoryImage').value = '';
        toggleModal(true);
    }

    function closeModal() { toggleModal(false); }

    // ── Fetch + Swal helpers ─────────────────────────────────────────────
    function postJSON(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body
        })
        .then(r => r.json())
        .then(data => {
            if (data.csrf_token) csrfInput.value = data.csrf_token;
            return data;
        });
    }

    function showAlert(icon, title, text) {
        return Swal.fire({ icon, title, text, confirmButtonColor: '#10b981' });
    }

    // ── Save ─────────────────────────────────────────────────────────────
    function saveCategory() {
        const name  = $('categoryName').value.trim();
        const slug  = $('categorySlug').value.trim();
        const image = $('categoryImage').files[0];

        if (!name) { showAlert('warning', 'Missing Information', 'Please enter a category name'); return; }

        const fd = new FormData();
        fd.append('<?= csrf_token() ?>', csrfInput.value);
        fd.append('categoryId', $('categoryId').value);
        fd.append('categoryName', name);
        fd.append('categorySlug', slug);
        if (image) fd.append('categoryImage', image);

        postJSON('<?= base_url('admin/category/save') ?>', fd)
            .then(data => {
                if (data.success) {
                    showAlert('success', 'Success!', data.message).then(() => { closeModal(); location.reload(); });
                } else {
                    showAlert('error', 'Error', data.message);
                }
            })
            .catch(() => showAlert('error', 'Error', 'An error occurred while saving category'));
    }

    // Close modal on backdrop click
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    // Move modal to <body> so it sits above the blurred <main>
    document.addEventListener('DOMContentLoaded', () => {
        if (modal) document.body.appendChild(modal);
        
        // Remove loading state after page loads
        setTimeout(() => {
            const container = $('categoryTableContainer');
            const loadingRow = $('loadingRow');
            if (container) {
                container.classList.remove('category-table-loading');
                container.classList.add('category-table-loaded');
            }
            if (loadingRow) loadingRow.remove();
            
            // Show category rows
            document.querySelectorAll('.category-row').forEach(row => {
                row.style.display = '';
            });
        }, 300);
    });
</script>

<?= $this->endSection() ?>