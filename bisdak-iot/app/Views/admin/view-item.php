<?php

/**
 * @var array{product_id: int|string, item_name: string, brand: string|null, category_id: int, barcode: string|null, price: float|string, cost: float|string, stock: int|string, low_stock_alert: int|string|null, unit_weight_grams: float|string|null, weight_tolerance_percent: float|string|null, item_image: string|null, description: string|null} $product
 * @var array<int, array{category_id: int, category_name: string}> $categories
 * @var array<int, array{image_filename: string, is_primary: bool}> $productImages
 * @var array{ml: string|null, nicotine_strength: string|null, flavor: string|null, manufactured_date: string|null, expiry_date: string|null}|null $eliquidDetail
 * @var array{puff_count: string|null, flavor: string|null, manufactured_date: string|null, expiry_date: string|null}|null $disposableDetail
 * @var array{color: string|null}|null $vapeKitDetail
 */
?>
<?= $this->extend('layouts/app_main') ?>

<?= $this->section('content') ?>

<!-- ── Page Header ───────────────────────────────────────────────────── -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-[#1a1a1a] tracking-tight">Product Detail</h1>
        <p class="text-sm text-gray-400 mt-0.5">Detail view · <span class="font-semibold text-emerald-600">Bisdak Vape Shop</span></p>
    </div>
    <a href="<?= base_url('admin/products') ?>"
        class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold uppercase tracking-wide bg-white border border-gray-200 text-gray-600 hover:border-emerald-500 hover:text-emerald-600 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        Back to Products
    </a>
</div>

<!-- ── Two-column layout ──────────────────────────────────────────────── -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- LEFT: Images + Barcode -->
    <div class="flex flex-col gap-5">

        <!-- Product Images -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                <span class="material-symbols-outlined text-gray-400 text-lg">photo_library</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Product Images</h3>
            </div>
            <div class="p-4">
                <?php if (!empty($productImages)): ?>
                    <?php
                    $primaryImg = null;
                    $otherImgs  = [];
                    foreach ($productImages as $img) {
                        if ($img['is_primary']) $primaryImg = $img;
                        else $otherImgs[] = $img;
                    }
                    if (!$primaryImg && !empty($productImages)) {
                        $primaryImg = $productImages[0];
                        $otherImgs  = array_slice($productImages, 1);
                    }
                    ?>
                    <?php if ($primaryImg): ?>
                        <div class="relative mb-3">
                            <img src="<?= base_url('uploads/products/' . esc((string) $primaryImg['image_filename'])) ?>"
                                class="w-full aspect-square object-cover rounded-xl border border-gray-100 shadow-sm"
                                alt="Primary product image">
                            <span class="absolute top-2 left-2 bg-emerald-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Primary</span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($otherImgs)): ?>
                        <div class="grid grid-cols-4 gap-2">
                            <?php foreach ($otherImgs as $img): ?>
                                <img src="<?= base_url('uploads/products/' . esc((string) $img['image_filename'])) ?>"
                                    class="w-full aspect-square object-cover rounded-lg border border-gray-100"
                                    alt="Product image">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif (!empty($product['item_image'])): ?>
                    <img src="<?= base_url('uploads/products/' . esc((string) $product['item_image'])) ?>"
                        class="w-full aspect-square object-cover rounded-xl border border-gray-100 shadow-sm"
                        alt="Product image">
                <?php else: ?>
                    <div class="w-full aspect-square rounded-xl bg-gray-50 border border-gray-100 flex flex-col items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-gray-200 text-5xl">image</span>
                        <p class="text-xs text-gray-300">No image uploaded</p>
                    </div>
                <?php endif; ?>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Update Product Image</p>
                    <form id="updateImageForm" enctype="multipart/form-data" class="space-y-3">
                        <?= csrf_field() ?>
                        <input type="file" id="itemImage" name="itemImage" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required
                            class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-bold file:text-[11px] hover:file:bg-emerald-100">
                        <button type="submit" id="updateImageBtn"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-[11px] font-bold uppercase tracking-wide bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors">
                            <span class="material-symbols-outlined text-sm">upload</span>
                            Upload New Image
                        </button>
                        <p class="text-[11px] text-gray-400">Allowed: JPG, JPEG, PNG, WEBP (max 5MB)</p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Barcode & Label -->
        <?php if (!empty($product['barcode'])): ?>
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">barcode</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Barcode Label</h3>
                    <button id="printBarcodeBtn"
                        class="ml-auto inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold uppercase bg-[#1a1a1a] text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <span class="material-symbols-outlined text-sm">print</span> Print
                    </button>
                </div>
                <div class="p-5">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-3">Label Preview</p>
                    <div id="productLabel" class="border-2 border-gray-200 rounded-xl p-5 bg-gray-50 text-center">
                        <svg id="barcodeImage" class="mb-3 mx-auto"></svg>
                        <p id="labelPrice" class="text-2xl font-extrabold text-[#1a1a1a]">₱<?= number_format((float) $product['price'], 2) ?></p>
                        <p class="text-xs font-bold text-gray-500 mt-1">Bisdak Vape Shop</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- RIGHT: Product Info -->
    <div class="lg:col-span-2 flex flex-col gap-5">

        <!-- Core Info -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                <span class="material-symbols-outlined text-gray-400 text-lg">info</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Basic Information</h3>

                <!-- Stock status badge -->
                <?php
                $stock = (int) ($product['stock'] ?? 0);
                $alert = (int) ($product['low_stock_alert'] ?? 0);
                if ($stock <= 0) {
                    $statusBadge = '<span class="ml-auto inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-500"><span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>Out of Stock</span>';
                } elseif ($alert > 0 && $stock <= $alert) {
                    $statusBadge = '<span class="ml-auto inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 inline-block"></span>Low Stock</span>';
                } else {
                    $statusBadge = '<span class="ml-auto inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>In Stock</span>';
                }
                echo $statusBadge;
                ?>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Item Name -->
                <div class="sm:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Item Name</label>
                    <p class="text-xl font-extrabold text-[#1a1a1a]"><?= esc((string) $product['item_name']) ?></p>
                </div>
                <!-- Brand -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Brand</label>
                    <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc((string) ($product['brand'] ?? '—')) ?></p>
                </div>
                <!-- Category -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Category</label>
                    <?php
                    $selectedCategory = '—';
                    foreach ($categories as $cat) {
                        if ($cat['category_id'] == $product['category_id']) {
                            $selectedCategory = esc((string) $cat['category_name']);
                            break;
                        }
                    }
                    ?>
                    <span class="inline-block bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1 rounded-full"><?= $selectedCategory ?></span>
                </div>
                <!-- Barcode -->
                <div class="sm:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Barcode</label>
                    <p class="font-mono text-sm text-[#1a1a1a] bg-gray-50 border border-gray-100 px-3 py-2 rounded-lg inline-block"><?= esc((string) ($product['barcode'] ?? '')) ?: '—' ?></p>
                </div>
            </div>
        </div>

        <!-- Pricing & Stock -->
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                <span class="material-symbols-outlined text-gray-400 text-lg">payments</span>
                <h3 class="text-sm font-bold text-[#1a1a1a]">Pricing & Stock</h3>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-gray-100">
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Price</p>
                    <p class="text-2xl font-extrabold text-emerald-600">₱<?= number_format((float) $product['price'], 2) ?></p>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Cost</p>
                    <p class="text-2xl font-extrabold text-[#1a1a1a]">₱<?= number_format((float) $product['cost'], 2) ?></p>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Stock</p>
                    <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= esc((string) $product['stock']) ?></p>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Alert At</p>
                    <p class="text-2xl font-extrabold text-[#1a1a1a]"><?= esc((string) ($product['low_stock_alert'] ?? '—')) ?></p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 divide-x divide-gray-100 border-t border-gray-100">
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Unit Weight</p>
                    <p class="text-lg font-extrabold text-[#1a1a1a]">
                        <?= isset($product['unit_weight_grams']) && $product['unit_weight_grams'] !== null ? number_format((float) $product['unit_weight_grams'], 3) . ' g' : '—' ?>
                    </p>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Weight Tolerance</p>
                    <p class="text-lg font-extrabold text-[#1a1a1a]">
                        <?= isset($product['weight_tolerance_percent']) && $product['weight_tolerance_percent'] !== null ? number_format((float) $product['weight_tolerance_percent'], 2) . '%' : '—' ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Category-Specific Details -->
        <?php if (!empty($eliquidDetail) || !empty($disposableDetail) || !empty($vapeKitDetail)): ?>
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg"><?= !empty($vapeKitDetail) ? 'devices' : 'science' ?></span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">
                        <?php if (!empty($eliquidDetail)): ?>E-Liquid Details
                        <?php elseif (!empty($disposableDetail)): ?>Disposable Details
                        <?php else: ?>Vape Kit Details
                    <?php endif; ?>
                    </h3>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php if (!empty($eliquidDetail)): ?>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Volume</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc((string) ($eliquidDetail['ml'] ?? '—')) ?> ml</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nicotine</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc((string) ($eliquidDetail['nicotine_strength'] ?? '—')) ?></p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Flavor</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc((string) ($eliquidDetail['flavor'] ?? '—')) ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Manufactured Date</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= !empty($eliquidDetail['manufactured_date']) ? date('M d, Y', strtotime((string) $eliquidDetail['manufactured_date'])) : '—' ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Expiry Date</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= !empty($eliquidDetail['expiry_date']) ? date('M d, Y', strtotime((string) $eliquidDetail['expiry_date'])) : '—' ?></p>
                        </div>
                    <?php elseif (!empty($disposableDetail)): ?>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Puff Count</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= esc((string) ($disposableDetail['puff_count'] ?? '—')) ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Flavor(s)</label>
                            <div class="flex flex-wrap gap-1.5">
                                <?php
                                $flavors = array_filter(array_map('trim', explode(',', (string) ($disposableDetail['flavor'] ?? ''))));
                                foreach ($flavors as $flavor):
                                ?>
                                    <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-0.5 rounded-full text-xs font-semibold"><?= esc((string) $flavor) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Manufactured Date</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= !empty($disposableDetail['manufactured_date']) ? date('M d, Y', strtotime((string) $disposableDetail['manufactured_date'])) : '—' ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Expiry Date</label>
                            <p class="text-sm font-semibold text-[#1a1a1a]"><?= !empty($disposableDetail['expiry_date']) ? date('M d, Y', strtotime((string) $disposableDetail['expiry_date'])) : '—' ?></p>
                        </div>
                    <?php elseif (!empty($vapeKitDetail)): ?>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Color(s)</label>
                            <div class="flex flex-wrap gap-1.5">
                                <?php
                                $colorMap = [
                                    'Black' => '#1a1a1a',
                                    'White' => '#ffffff',
                                    'Silver' => '#c0c0c0',
                                    'Red' => '#ef4444',
                                    'Blue' => '#3b82f6',
                                    'Navy' => '#1e3a5f',
                                    'Green' => '#22c55e',
                                    'Gold' => '#d4a017',
                                    'Rose Gold' => '#b76e79',
                                    'Purple' => '#a855f7',
                                    'Pink' => '#ec4899',
                                    'Orange' => '#f97316',
                                    'Teal' => '#14b8a6',
                                    'Brown' => '#92400e',
                                ];
                                $kitColors = array_filter(array_map('trim', explode(',', (string) ($vapeKitDetail['color'] ?? ''))));
                                foreach ($kitColors as $c):
                                    $hex = $colorMap[$c] ?? '#6b7280';
                                ?>
                                    <span class="inline-flex items-center gap-1.5 bg-gray-50 text-gray-700 border border-gray-200 px-2.5 py-1 rounded-full text-xs font-semibold">
                                        <span class="w-3 h-3 rounded-full flex-shrink-0 <?= $c === 'White' ? 'border border-gray-300' : '' ?>" style="background:<?= $hex ?>"></span>
                                        <?= esc((string) $c) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Description -->
        <?php if (!empty($product['description'])): ?>
            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-50">
                    <span class="material-symbols-outlined text-gray-400 text-lg">description</span>
                    <h3 class="text-sm font-bold text-[#1a1a1a]">Description</h3>
                </div>
                <div class="p-5">
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap"><?= esc((string) $product['description']) ?></p>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php if (!empty($product['barcode'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        JsBarcode(document.getElementById('barcodeImage'), <?= json_encode(esc((string) $product['barcode'])) ?>, {
            format: 'CODE128',
            width: 2.5,
            height: 60,
            displayValue: true,
            fontSize: 14,
            margin: 5
        });

        document.getElementById('printBarcodeBtn')?.addEventListener('click', function() {
            const numCopies = <?= (int) ($product['stock'] ?? 1) ?>;
            const productLabel = document.getElementById('productLabel');
            const printWindow = window.open('', '', 'height=600,width=1200');
            printWindow.document.write('<html><head><title>Print Product Labels</title>');
            printWindow.document.write('<style>*{margin:0;padding:0;box-sizing:border-box;}body{font-family:Arial,sans-serif;padding:0.5in;}.label-container{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}.label{border:2px solid #000;padding:20px;text-align:center;page-break-inside:avoid;}.label svg{margin-bottom:12px;max-width:100%;}.label .price{font-size:28px;font-weight:bold;margin:8px 0;}.label .store{font-weight:bold;font-size:13px;color:#555;}@page{size:A4 portrait;margin:0.5in;}</style>');
            printWindow.document.write('</head><body><div class="label-container">');
            for (let i = 0; i < numCopies; i++) {
                printWindow.document.write('<div class="label">' + productLabel.innerHTML + '</div>');
            }
            printWindow.document.write('</div></body></html>');
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 250);
        });
    </script>
<?php endif; ?>

<script>
    document.getElementById('updateImageForm')?.addEventListener('submit', async function(event) {
        event.preventDefault();

        const form = event.currentTarget;
        const fileInput = document.getElementById('itemImage');
        const submitBtn = document.getElementById('updateImageBtn');

        if (!fileInput?.files?.length) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'No File Selected',
                    text: 'Please choose an image to upload.'
                });
            }
            return;
        }

        const formData = new FormData(form);
        const originalLabel = submitBtn?.innerHTML;

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Uploading...';
        }

        try {
            const response = await fetch('<?= base_url('admin/products/update-image/' . esc((string) $product['product_id'])) ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to update product image.');
            }

            if (window.Swal) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Image Updated',
                    text: data.message || 'Product image updated successfully.',
                    timer: 1400,
                    showConfirmButton: false
                });
            }

            window.location.reload();
        } catch (error) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: error.message || 'Failed to update product image.'
                });
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalLabel || 'Upload New Image';
            }
        }
    });
</script>

<?= $this->endSection() ?>