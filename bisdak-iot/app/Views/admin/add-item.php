<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ───────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Add Product</h1>
        <p class="text-sm text-gray-400 mt-0.5">Create a new inventory item at <span
                class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <a href="<?= base_url('admin/products') ?>"
        class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold uppercase tracking-wide bg-white border border-gray-200 text-gray-600 hover:border-emerald-500 hover:text-emerald-600 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        Back to Products
    </a>
</div>

<form id="addProductForm">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- ══ LEFT COLUMN: Images & Barcode ══════════════════════════════ -->
        <div class="flex flex-col gap-5">

            <!-- Image Upload -->
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">photo_library</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Product Images</h3>
                    <span class="ml-auto text-[10px] text-gray-400 font-medium">max 5 · 5MB each</span>
                </div>
                <div class="p-4">
                    <!-- Drop Zone -->
                    <div id="imageUploadZone"
                        class="border-2 border-dashed border-gray-200 hover:border-emerald-400 rounded-xl cursor-pointer transition-all group bg-gray-50 min-h-[160px]">
                        <!-- Placeholder -->
                        <div id="imagePlaceholder"
                            class="flex flex-col items-center justify-center py-10 gap-2 text-center px-4">
                            <div
                                class="w-14 h-14 rounded-full bg-gray-100 group-hover:bg-emerald-50 flex items-center justify-center transition-colors">
                                <span
                                    class="material-symbols-outlined text-3xl text-gray-300 group-hover:text-emerald-500 transition-colors">add_photo_alternate</span>
                            </div>
                            <p class="text-sm font-semibold text-gray-500">Click to upload images</p>
                            <p class="text-[11px] text-gray-300">JPG, PNG, WEBP — first image is primary</p>
                        </div>
                        <!-- Preview Grid -->
                        <div id="imagePreviewGrid" class="hidden p-3 grid grid-cols-3 gap-2"></div>
                    </div>
                    <input type="file" id="itemImages" name="itemImages[]"
                        accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" multiple>
                </div>
            </div>

            <!-- Barcode -->
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">barcode</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Barcode</h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex gap-2">
                        <input type="text" id="barcode" name="barcode"
                            class="flex-1 bg-gray-50 border border-gray-200 text-[#1a1a1a] font-mono px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:outline-none transition-colors"
                            placeholder="Auto-generated on save" readonly>
                    </div>
                    <!-- Label Preview (hidden until generated) -->
                    <div id="barcodeDisplay" class="hidden">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Label Preview</p>
                            <button type="button" id="printBarcodeBtn"
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-bold bg-[#1a1a1a] hover:bg-gray-700 text-white rounded-lg transition-colors">
                                <span class="material-symbols-outlined text-sm">print</span> Print
                            </button>
                        </div>
                        <div id="productLabel" class="border-2 border-gray-200 rounded-xl p-4 bg-gray-50 text-center">
                            <svg id="barcodeImage" class="mb-2 mx-auto"></svg>
                            <p id="labelPrice" class="text-xl font-extrabold text-[#1a1a1a]">₱0.00</p>
                            <p class="text-xs font-bold text-gray-500 mt-0.5">Bisdak Vape Shop</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ══ RIGHT COLUMN: Form Cards ═══════════════════════════════════ -->
        <div class="lg:col-span-2 flex flex-col gap-5">

            <!-- Basic Info Card -->
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">info</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Basic Information</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Product
                                Name <span class="text-red-400">*</span></label>
                            <input type="text" id="itemName" name="itemName" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="Enter product name">
                            <p id="nameWarning"
                                class="hidden mt-1 text-[11px] font-semibold text-red-500 flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">warning</span>
                                Product already exists.
                            </p>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Serial
                                Code <span class="text-red-400">*</span></label>
                            <input type="text" id="productCode" name="productCode" required maxlength="7"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] font-mono uppercase px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="e.g. VPA-000">
                            <p class="text-[11px] text-slate-1000 font-mono mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">info</span> Format must be VPA-000 (example serial: VPA-000-001)
                            </p>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Brand</label>
                            <input type="text" id="brand" name="brand"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="Enter brand name">
                        </div>
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Category
                            <span class="text-red-400">*</span></label>
                        <select id="categoryId" name="categoryId" required
                            class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= esc($category['category_id']) ?>"
                                    data-name="<?= esc($category['category_name']) ?>">
                                    <?= esc($category['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- E-Liquid Fields (shown dynamically) -->
                    <div id="liquidMlField" class="hidden space-y-4 pt-2 border-t border-gray-100">
                        <p
                            class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">science</span> E-Liquid Details
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Volume
                                    (ml)</label>
                                <input type="number" id="liquidMl" name="liquidMl" min="0"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                    placeholder="e.g., 30">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Flavor</label>
                                <input type="text" id="liquidFlavor" name="liquidFlavor"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                    placeholder="e.g., Strawberry">
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Nicotine
                                Strength</label>
                            <div
                                class="w-full bg-gray-50 border border-gray-200 px-3 py-2.5 rounded-lg focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500 transition-colors min-h-[44px]">
                                <div id="nicotineTags" class="flex flex-wrap gap-1.5 mb-1"></div>
                                <input type="text" id="nicotineInput"
                                    class="w-full bg-transparent text-[#1a1a1a] text-sm outline-none placeholder:text-gray-300"
                                    placeholder="Type and press Enter…">
                                <input type="hidden" id="liquidNicotine" name="liquidNicotine">
                            </div>
                            <p class="text-[10px] text-gray-300 mt-1">Press Enter or comma to add strengths (e.g. 3mg, 6mg)</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Manufactured
                                    Date</label>
                                <input type="date" id="manufacturedDate" name="manufacturedDate"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Expiry
                                    Date</label>
                                <input type="date" id="expiryDate" name="expiryDate"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Device Fields (shown dynamically) -->
                    <div id="vapeKitField" class="hidden space-y-4 pt-2 border-t border-gray-100">
                        <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">devices</span> Device Details
                        </p>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Color(s) <span class="text-red-400">*</span></label>
                            <div class="w-full bg-gray-50 border border-gray-200 px-3 py-2.5 rounded-lg focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500 transition-colors min-h-[44px]">
                                <div id="colorTags" class="flex flex-wrap gap-1.5 mb-1"></div>
                                <input type="text" id="colorInput"
                                    class="w-full bg-transparent text-[#1a1a1a] text-sm outline-none placeholder:text-gray-300"
                                    placeholder="Type and press Enter…">
                                <input type="hidden" id="deviceColor" name="deviceColor">
                            </div>
                            <p class="text-[10px] text-gray-300 mt-1">Press Enter or comma to add colors (e.g. Black, Rose Gold)</p>
                        </div>
                    </div>

                    <!-- Disposable Fields (shown dynamically) -->
                    <div id="disposableField" class="hidden space-y-4 pt-2 border-t border-gray-100">
                        <p
                            class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">vaping_rooms</span> Disposable Details
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Puff
                                    Count</label>
                                <input type="text" id="puffCount" name="puffCount"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                    placeholder="e.g., 10k, 15k">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Flavor(s)</label>
                                <div
                                    class="w-full bg-gray-50 border border-gray-200 px-3 py-2.5 rounded-lg focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500 transition-colors min-h-[44px]">
                                    <div id="flavorTags" class="flex flex-wrap gap-1.5 mb-1"></div>
                                    <input type="text" id="disposableFlavorInput"
                                        class="w-full bg-transparent text-[#1a1a1a] text-sm outline-none placeholder:text-gray-300"
                                        placeholder="Type and press Enter…">
                                    <input type="hidden" id="disposableFlavor" name="disposableFlavor">
                                </div>
                                <p class="text-[10px] text-gray-300 mt-1">Press Enter or comma to add flavors</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Manufactured
                                    Date</label>
                                <input type="date" id="disposableManufacturedDate" name="disposableManufacturedDate"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Expiry
                                    Date</label>
                                <input type="date" id="disposableExpiryDate" name="disposableExpiryDate"
                                    class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Stock Card -->
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">payments</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Pricing & Stock</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Selling
                                Price (₱) <span class="text-red-400">*</span></label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required readonly
                                class="w-full bg-gray-100 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:outline-none transition-colors cursor-not-allowed"
                                placeholder="0.00">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Cost
                                Price (₱) <span class="text-red-400">*</span></label>
                            <input type="number" id="cost" name="cost" step="0.01" min="0" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="0.00">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Initial Stock
                                Qty <span class="text-red-400">*</span></label>
                            <input type="number" id="stock" name="stock" min="0" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="0">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Low
                                Stock Alert Level</label>
                            <input type="number" id="lowStockAlert" name="lowStockAlert" min="0"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="e.g., 10">
                            <p class="text-[11px] text-slate-1000 font-mono mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">info</span> Alert fires when stock falls
                                below this number
                            </p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Markup Price (%)</label>
                            <select id="markup" name="markup"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors">
                                <option value="" disabled selected>Select Markup %</option>
                                <option value="0">No Markup (0%)</option>
                                <option value="10">Markup (10%)</option>
                                <option value="15">Markup (15%)</option>
                                <option value="20">Markup (20%)</option>
                                <option value="25">Markup (25%)</option>
                                <option value="30">Markup (30%)</option>
                            </select>
                            <p class="text-[11px] text-slate-1000 font-mono mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">info</span> Selling price = cost + markup
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Unit Weight (grams) <span class="text-red-400">*</span></label>
                            <input type="number" id="unitWeightGrams" name="unitWeightGrams" min="0.001" step="0.001" required
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="e.g., 12.500">
                            <p class="text-[11px] text-slate-1000 font-mono mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">info</span> Used by load-cell restocking to compute quantity
                            </p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Weight Tolerance (%)</label>
                            <input type="number" id="weightTolerancePercent" name="weightTolerancePercent" min="0" max="100" step="0.01" value="3.00"
                                class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] px-3 py-2.5 text-sm rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-colors"
                                placeholder="Default: 3.00">
                            <p class="text-[11px] text-slate-1000 font-mono mt-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">info</span> Compensates for minor sensor weight variation
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Card -->
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">description</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Description</h3>
                    <span id="descCharCount" class="ml-auto text-[10px] text-gray-300 font-mono">0 / 5000</span>
                </div>
                <div class="p-5">
                    <textarea rows="4" id="description" name="description" maxlength="5000"
                        class="w-full bg-gray-50 border border-gray-200 text-[#1a1a1a] text-sm leading-relaxed px-3 py-2.5 rounded-lg focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none resize-none transition-colors placeholder:text-slate-500"
                        placeholder="Describe the product — features, specifications, notes…"></textarea>
                    <p class="text-[11px] text-slate-1000 font-mono mt-1.5 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">info</span> Keep it concise for quick reference
                        at the counter.
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button type="submit" id="submitBtn"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 font-bold text-sm uppercase tracking-wider rounded-lg transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-lg">save</span>
                    Save Product
                </button>
                <a href="<?= base_url('admin/products') ?>"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-white border border-gray-200 text-gray-500 hover:border-red-300 hover:text-red-500 px-6 py-3 font-bold text-sm uppercase tracking-wider rounded-lg transition-colors text-center">
                    <span class="material-symbols-outlined text-lg">close</span>
                    Cancel
                </a>
            </div>

        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function() {
        'use strict';

        /* ================================================================
           CONFIG
        ================================================================ */
        const BARCODE_CFG = {
            format: 'CODE128',
            width: 2.5,
            height: 60,
            displayValue: true,
            fontSize: 14,
            margin: 5
        };
        const IMAGE_CFG = {
            maxSize: 5 * 1024 * 1024,
            types: ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'],
            limit: 5
        };

        /* ================================================================
           DOM CACHE
        ================================================================ */
        const $ = (id) => document.getElementById(id);

        const dom = {
            form: $('addProductForm'),
            submitBtn: $('submitBtn'),
            // Basic info
            itemName: $('itemName'),
            productCode: $('productCode'),
            nameWarning: $('nameWarning'),
            category: $('categoryId'),
            // Images
            imageInput: $('itemImages'),
            uploadZone: $('imageUploadZone'),
            placeholder: $('imagePlaceholder'),
            previewGrid: $('imagePreviewGrid'),
            // Barcode
            barcode: $('barcode'),
            barcodeDisplay: $('barcodeDisplay'),
            barcodeImage: $('barcodeImage'),
            printBtn: $('printBarcodeBtn'),
            labelPrice: $('labelPrice'),
            // Pricing
            price: $('price'),
            cost: $('cost'),
            stock: $('stock'),
            markup: $('markup'),
            unitWeightGrams: $('unitWeightGrams'),
            weightTolerancePercent: $('weightTolerancePercent'),
            // Category-specific panels
            liquidPanel: $('liquidMlField'),
            disposablePanel: $('disposableField'),
            vapeKitPanel: $('vapeKitField'),
            // Color tags (vape kit)
            colorContainer: $('colorTags'),
            colorInput: $('colorInput'),
            colorHidden: $('deviceColor'),
            // Flavor tags (disposable)
            flavorContainer: $('flavorTags'),
            flavorInput: $('disposableFlavorInput'),
            flavorHidden: $('disposableFlavor'),
            // Nicotine tags (e-liquid)
            nicotineContainer: $('nicotineTags'),
            nicotineInput: $('nicotineInput'),
            nicotineHidden: $('liquidNicotine'),
            // Description
            description: $('description'),
            descCharCount: $('descCharCount'),
        };

        /* ================================================================
           UTILITIES
        ================================================================ */
        function escapeHtml(text) {
            const d = document.createElement('div');
            d.textContent = String(text ?? '');
            return d.innerHTML;
        }

        function showError(title, message) {
            Swal.fire({
                icon: 'error',
                title,
                text: message,
                confirmButtonColor: '#58c767',
                position: 'top-end',
                toast: true,
                timer: 4000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        }

        function showSuccess(title, message, timer = 1000) {
            return Swal.fire({
                icon: 'success',
                title,
                text: message,
                timer,
                timerProgressBar: true,
                showConfirmButton: false,
                position: 'top-end',
                toast: true,
                background: '#58c767',
                color: '#ffffff',
                iconColor: '#ffffff'
            });
        }

        function getCategoryName() {
            const opt = dom.category.options[dom.category.selectedIndex];
            return (opt?.dataset.name || '').toLowerCase().trim();
        }

        function readCookie(name) {
            const key = `${name}=`;
            const chunks = document.cookie ? document.cookie.split(';') : [];
            for (const chunk of chunks) {
                const part = chunk.trim();
                if (part.startsWith(key)) {
                    return decodeURIComponent(part.substring(key.length));
                }
            }
            return '';
        }

        /* ================================================================
           IMAGE UPLOAD
        ================================================================ */
        const ImageUpload = (() => {
            let files = [];

            function render() {
                dom.previewGrid.innerHTML = '';
                if (!files.length) {
                    dom.placeholder.classList.remove('hidden');
                    dom.previewGrid.classList.add('hidden');
                    return;
                }
                dom.placeholder.classList.add('hidden');
                dom.previewGrid.classList.remove('hidden');

                files.forEach((file, i) => {
                    const card = document.createElement('div');
                    card.className = 'relative group';
                    card.innerHTML = `
                    <img src="${URL.createObjectURL(file)}" class="w-full aspect-square object-cover rounded-lg border-2 ${i === 0 ? 'border-emerald-500' : 'border-gray-200'} shadow-sm">
                    ${i === 0 ? '<span class="absolute top-1 left-1 bg-emerald-500 text-white text-[8px] px-1.5 py-0.5 rounded font-bold uppercase">Primary</span>' : ''}
                    <button type="button" data-idx="${i}" class="remove-image-btn absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">&times;</button>`;
                    dom.previewGrid.appendChild(card);
                });

                if (files.length < IMAGE_CFG.limit) {
                    const tile = document.createElement('div');
                    tile.className = 'flex items-center justify-center aspect-square rounded-lg border-2 border-dashed border-gray-200 hover:border-emerald-400 cursor-pointer transition-colors';
                    tile.innerHTML = '<span class="material-symbols-outlined text-2xl text-gray-300">add</span>';
                    tile.addEventListener('click', (e) => {
                        e.stopPropagation();
                        dom.imageInput.click();
                    });
                    dom.previewGrid.appendChild(tile);
                }
            }

            function addFiles(fileList) {
                for (const file of Array.from(fileList)) {
                    if (files.length >= IMAGE_CFG.limit) {
                        showError('Limit Reached', 'Maximum 5 images allowed');
                        break;
                    }
                    if (file.size > IMAGE_CFG.maxSize) {
                        showError('File Too Large', `"${file.name}" exceeds 5MB`);
                        continue;
                    }
                    if (!IMAGE_CFG.types.includes(file.type)) {
                        showError('Invalid Type', `"${file.name}" is not JPG, PNG or WEBP`);
                        continue;
                    }
                    files.push(file);
                }
                render();
            }

            function remove(idx) {
                files.splice(idx, 1);
                render();
            }

            function getFiles() {
                return files;
            }

            // Bind events
            dom.uploadZone?.addEventListener('click', (e) => {
                if (!e.target.closest('.remove-image-btn')) dom.imageInput.click();
            });
            dom.imageInput?.addEventListener('change', function() {
                addFiles(this.files);
                this.value = '';
            });
            dom.previewGrid?.addEventListener('click', (e) => {
                const btn = e.target.closest('.remove-image-btn');
                if (btn) {
                    e.stopPropagation();
                    remove(parseInt(btn.dataset.idx));
                }
            });

            return {
                getFiles
            };
        })();

        /* ================================================================
           TAG INPUT FACTORY — reusable for flavor, nicotine, etc.
        ================================================================ */
        function createTagInput({ container, input, hidden, removeClass, label, max = 10 }) {
            let tags = [];

            function render() {
                if (!container) return;
                container.innerHTML = tags.map((name, i) =>
                    `<span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-0.5 rounded-full text-xs font-semibold">
                    ${escapeHtml(name)}
                    <button type="button" data-idx="${i}" class="${removeClass} hover:text-red-500 transition-colors font-bold text-base leading-none">&times;</button>
                </span>`
                ).join('');
            }

            function sync() {
                if (hidden) hidden.value = tags.join(', ');
            }

            function add(name) {
                name = name.trim();
                if (!name) return;
                if (tags.includes(name)) { showError('Duplicate', `This ${label} was already added`); return; }
                if (tags.length >= max) { showError('Limit', `Maximum ${max} ${label}s allowed`); return; }
                tags.push(name);
                render();
                sync();
                if (input) input.value = '';
            }

            function remove(idx) { tags.splice(idx, 1); render(); sync(); }
            function reset() { tags = []; render(); sync(); }
            function count() { return tags.length; }

            container?.addEventListener('click', (e) => {
                const btn = e.target.closest('.' + removeClass);
                if (btn) remove(parseInt(btn.dataset.idx));
            });
            input?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    const v = e.target.value.replace(/,/g, '').trim();
                    if (v) add(v);
                }
            });
            input?.addEventListener('blur', function () {
                if (this.value.trim()) add(this.value.trim());
            });

            return { add, reset, count };
        }

        const FlavorTags = createTagInput({
            container: dom.flavorContainer, input: dom.flavorInput, hidden: dom.flavorHidden,
            removeClass: 'remove-flavor', label: 'flavor'
        });

        const NicotineTags = createTagInput({
            container: dom.nicotineContainer, input: dom.nicotineInput, hidden: dom.nicotineHidden,
            removeClass: 'remove-nicotine', label: 'nicotine strength'
        });

        const ColorTags = createTagInput({
            container: dom.colorContainer, input: dom.colorInput, hidden: dom.colorHidden,
            removeClass: 'remove-color', label: 'color'
        });

        /* ================================================================
           CATEGORY FIELDS — show/hide panels on category change
        ================================================================ */
        const CategoryFields = (() => {
            const dynamicIds = ['liquidMl', 'liquidFlavor', 'manufacturedDate', 'expiryDate', 'puffCount', 'disposableManufacturedDate', 'disposableExpiryDate'];

            function update() {
                const name = getCategoryName();
                dom.liquidPanel.classList.add('hidden');
                dom.disposablePanel.classList.add('hidden');
                dom.vapeKitPanel.classList.add('hidden');

                dynamicIds.forEach(id => {
                    const el = $(id);
                    if (el) el.value = '';
                });
                FlavorTags.reset();
                NicotineTags.reset();
                ColorTags.reset();

                if (name.includes('liquid') || name.includes('e-liquid')) dom.liquidPanel.classList.remove('hidden');
                else if (name.includes('disposable')) dom.disposablePanel.classList.remove('hidden');
                else if (name.includes('kit') || name.includes('device')) dom.vapeKitPanel.classList.remove('hidden');
            }

            dom.category?.addEventListener('change', update);
            return {
                update
            };
        })();

        /* ================================================================
           PRICING — auto-calculate selling price from cost + markup
        ================================================================ */
        const Pricing = (() => {
            function recalc() {
                const cost = parseFloat(dom.cost.value) || 0;
                const markup = parseFloat(dom.markup.value) || 0;
                const selling = cost * (1 + markup / 100);
                dom.price.value = selling > 0 ? selling.toFixed(2) : '';
                updateBarcodeLabel();
            }

            function updateBarcodeLabel() {
                if (dom.barcode.value && !dom.barcodeDisplay.classList.contains('hidden')) {
                    dom.labelPrice.textContent = '₱' + (parseFloat(dom.price.value) || 0).toFixed(2);
                }
            }

            async function checkPriceVsCost() {
                const price = parseFloat(dom.price.value);
                const cost = parseFloat(dom.cost.value);
                if (price < cost) {
                    const r = await Swal.fire({
                        icon: 'warning',
                        title: 'Price Below Cost',
                        html: `Selling price <b>₱${price.toFixed(2)}</b> is lower than cost <b>₱${cost.toFixed(2)}</b>.<br>
                           <span class="text-red-600 font-bold">You'll lose ₱${(cost - price).toFixed(2)} per unit!</span><br>Continue anyway?`,
                        showCancelButton: true,
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, Continue',
                        cancelButtonText: 'Let Me Fix It'
                    });
                    return r.isConfirmed;
                }
                return true;
            }

            dom.cost?.addEventListener('input', recalc);
            dom.markup?.addEventListener('change', recalc);
            dom.price?.addEventListener('input', updateBarcodeLabel);

            return {
                checkPriceVsCost
            };
        })();

        /* ================================================================
           BARCODE — auto-generate & print
        ================================================================ */
        const Barcode = (() => {
            async function generate() {
                const res = await fetch('<?= base_url('admin/products/generate-barcode') ?>', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    dom.barcode.value = data.barcode;
                    JsBarcode(dom.barcodeImage, data.barcode, BARCODE_CFG);
                    dom.labelPrice.textContent = '₱' + (parseFloat(dom.price.value) || 0).toFixed(2);
                    dom.barcodeDisplay.classList.remove('hidden');
                    return true;
                }
                throw new Error(data.message || 'Failed to generate barcode');
            }

            function print() {
                const copies = parseInt(dom.stock.value) || 1;
                const html = $('productLabel').innerHTML;
                const w = window.open('', '', 'height=600,width=1200');
                w.document.write(`<html><head><title>Print Product Labels</title>
                <style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:Arial,sans-serif;padding:0.5in;}
                .lc{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}
                .l{border:2px solid #000;padding:20px;text-align:center;page-break-inside:avoid;}
                .l svg{margin-bottom:12px;max-width:100%;}.price{font-size:26px;font-weight:bold;}
                .store{font-weight:bold;font-size:12px;color:#555;margin-top:6px;}
                @page{size:A4 portrait;margin:0.5in;}</style></head><body><div class="lc">`);
                for (let i = 0; i < copies; i++) w.document.write(`<div class="l">${html}</div>`);
                w.document.write('</div></body></html>');
                w.document.close();
                w.focus();
                setTimeout(() => {
                    w.print();
                    w.close();
                }, 250);
            }

            dom.printBtn?.addEventListener('click', print);
            return {
                generate
            };
        })();

        /* ================================================================
           DUPLICATE NAME CHECK
        ================================================================ */
        const NameCheck = (() => {
            let isDuplicate = false;
            let timeout;

            function check() {
                clearTimeout(timeout);
                dom.nameWarning.classList.add('hidden');
                dom.itemName.classList.remove('!border-red-400');
                isDuplicate = false;

                const val = dom.itemName.value.trim();
                if (!val) return;

                timeout = setTimeout(async () => {
                    try {
                        const res = await fetch(`<?= base_url('admin/products/check-name') ?>?name=${encodeURIComponent(val)}`);
                        const data = await res.json();
                        if (data.exists) {
                            isDuplicate = true;
                            dom.itemName.classList.add('!border-red-400');
                            dom.nameWarning.classList.remove('hidden');
                        }
                    } catch (_) {}
                }, 500);
            }

            dom.itemName?.addEventListener('input', check);
            return {
                get isDuplicate() {
                    return isDuplicate;
                }
            };
        })();

        /* ================================================================
           DESCRIPTION CHAR COUNTER
        ================================================================ */
        function initDescCounter() {
            if (!dom.description || !dom.descCharCount) return;
            const update = () => {
                dom.descCharCount.textContent = `${dom.description.value.length} / 5000`;
            };
            dom.description.addEventListener('input', update);
            update();
        }

        /* ================================================================
           FORM VALIDATION
        ================================================================ */
        function validate() {
            if (!dom.itemName.value.trim()) {
                showError('Validation', 'Product name is required');
                dom.itemName.focus();
                return false;
            }

            const productCode = (dom.productCode.value || '').trim().toUpperCase();
            dom.productCode.value = productCode;
            if (!/^VPA-[0-9]{3}$/.test(productCode)) {
                showError('Validation', 'Product code must follow VPA-000 format.');
                dom.productCode.focus();
                return false;
            }

            if (!dom.category.value) {
                showError('Validation', 'Please select a category');
                dom.category.focus();
                return false;
            }

            const cat = getCategoryName();
            if (cat.includes('disposable')) {
                if (!$('puffCount').value.trim()) {
                    showError('Validation', 'Puff count is required');
                    $('puffCount').focus();
                    return false;
                }
                if (FlavorTags.count() === 0) {
                    showError('Validation', 'At least one flavor is required');
                    dom.flavorInput.focus();
                    return false;
                }
            } else if (cat.includes('liquid') || cat.includes('e-liquid')) {
                if (!$('liquidMl').value.trim()) {
                    showError('Validation', 'Volume (ml) is required');
                    $('liquidMl').focus();
                    return false;
                }
                if (!$('liquidFlavor').value.trim()) {
                    showError('Validation', 'Flavor is required');
                    $('liquidFlavor').focus();
                    return false;
                }
            } else if (cat.includes('kit') || cat.includes('device')) {
                if (ColorTags.count() === 0) {
                    showError('Validation', 'At least one color is required');
                    return false;
                }
            }

            const stock = parseInt(dom.stock.value);
            const price = parseFloat(dom.price.value);
            const cost = parseFloat(dom.cost.value);
            if (isNaN(stock) || stock < 0) {
                showError('Validation', 'Enter a valid stock quantity');
                dom.stock.focus();
                return false;
            }
            if (isNaN(price) || price <= 0) {
                showError('Validation', 'Enter a valid selling price');
                dom.cost.focus();
                return false;
            }
            if (isNaN(cost) || cost < 0) {
                showError('Validation', 'Enter a valid cost price');
                dom.cost.focus();
                return false;
            }

            const unitWeight = parseFloat(dom.unitWeightGrams.value);
            if (isNaN(unitWeight) || unitWeight <= 0) {
                showError('Validation', 'Unit weight must be greater than 0 grams');
                dom.unitWeightGrams.focus();
                return false;
            }

            const tolerance = dom.weightTolerancePercent.value.trim() === '' ? 3 : parseFloat(dom.weightTolerancePercent.value);
            if (isNaN(tolerance) || tolerance < 0 || tolerance > 100) {
                showError('Validation', 'Weight tolerance must be between 0 and 100');
                dom.weightTolerancePercent.focus();
                return false;
            }

            return true;
        }

        /* ================================================================
           FORM SUBMIT
        ================================================================ */
        async function handleSubmit(e) {
            e.preventDefault();

            if (NameCheck.isDuplicate) {
                showError('Duplicate Product', 'Product already exists!');
                dom.itemName.focus();
                return;
            }
            if (!validate()) return;
            if (!await Pricing.checkPriceVsCost()) {
                dom.cost.focus();
                return;
            }

            try {
                dom.submitBtn.disabled = true;
                dom.submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span><span class="animate-pulse">Generating barcode…</span>';

                if (!dom.barcode.value) await Barcode.generate();

                dom.submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span><span class="animate-pulse">Saving…</span>';

                const fd = new FormData(dom.form);
                fd.delete('itemImages[]');
                ImageUpload.getFiles().forEach(f => fd.append('itemImages[]', f));

                const csrfValue = readCookie('<?= config('Security')->cookieName ?>');
                if (csrfValue) {
                    fd.set('<?= csrf_token() ?>', csrfValue);
                }

                const res = await fetch('<?= base_url('admin/products/save') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: fd
                });
                const data = await res.json();

                if (data.success) {
                    await showSuccess('Saved!', data.message || 'Product saved successfully', 1500);
                    window.location.href = '<?= base_url('admin/products') ?>';
                } else {
                    throw new Error(data.message || 'Failed to save');
                }
            } catch (err) {
                showError('Error', err.message || 'An error occurred while saving');
                dom.submitBtn.disabled = false;
                dom.submitBtn.innerHTML = '<span class="material-symbols-outlined">save</span><span>Save Product</span>';
            }
        }

        dom.form?.addEventListener('submit', handleSubmit);

        /* ================================================================
           INIT
        ================================================================ */
        document.addEventListener('DOMContentLoaded', () => {
            CategoryFields.update();
            initDescCounter();

            dom.productCode?.addEventListener('input', function() {
                const raw = (this.value || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                const prefix = raw.replace(/[^A-Z]/g, '').slice(0, 3);
                const suffix = raw.replace(/[^0-9]/g, '').slice(0, 3);
                this.value = prefix + (prefix.length === 3 ? '-' : '') + suffix;
            });
        });

    })();
</script>
<?= $this->endSection() ?>