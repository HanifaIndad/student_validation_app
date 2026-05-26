<?= $this->extend('layouts/web_main') ?>

<?= $this->section('title') ?><?= esc($product['item_name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="py-10 px-4 max-w-6xl mx-auto">

    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center gap-1.5 text-[10px] uppercase font-bold tracking-widest text-gray-400">
            <li><a href="<?= base_url('/') ?>" class="hover:text-black transition-colors">Home</a></li>
            <li>/</li>
            <?php if (!empty($product['category_name'])): ?>
                <li><span><?= esc($product['category_name']) ?></span></li>
                <li>/</li>
            <?php endif; ?>
            <li class="text-black"><?= esc($product['item_name']) ?></li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        <!-- ══ LEFT: Images ══════════════════════════════════════════════ -->
        <div>
            <?php
                $images = $productImages ?? [];
                $primaryImg = null;
                $otherImgs  = [];
                $vapeKitColors = [];
                $disposableFlavors = [];

                if (!empty($product['vapekit_details']['color'])) {
                    $vapeKitColors = array_values(array_filter(array_map('trim', explode(',', $product['vapekit_details']['color']))));
                }
                if (!empty($product['disposable_details']['flavor'])) {
                    $disposableFlavors = array_values(array_filter(array_map('trim', explode(',', $product['disposable_details']['flavor']))));
                }

                foreach ($images as $img) {
                    if ($img['is_primary']) $primaryImg = $img;
                    else $otherImgs[] = $img;
                }
                if (!$primaryImg && !empty($images)) {
                    $primaryImg = $images[0];
                    $otherImgs  = array_slice($images, 1);
                }
                $fallback = 'https://placehold.co/600x600/e5e7eb/9ca3af?text=No+Image';
            ?>

            <!-- Main Image -->
            <div class="bg-gray-50 border border-gray-100 overflow-hidden relative" style="aspect-ratio:1/1">
                <?php if ($product['status'] === 'out_of_stock'): ?>
                    <span class="absolute top-3 left-3 bg-black text-white text-[9px] px-3 py-1 uppercase font-bold z-10">Sold Out</span>
                <?php elseif ($product['status'] === 'low_stock'): ?>
                    <span class="absolute top-3 left-3 bg-yellow-600 text-white text-[9px] px-3 py-1 uppercase font-bold z-10">
                        <?= ((int) ($product['stock'] ?? 0) === 1) ? 'Last Item' : 'Low Stock' ?>
                    </span>
                <?php endif; ?>
                <img id="mainImage"
                     src="<?= $primaryImg ? base_url('uploads/products/' . esc($primaryImg['image_filename'])) : $fallback ?>"
                     alt="<?= esc($product['item_name']) ?>"
                     class="w-full h-full object-cover">
            </div>

            <!-- Thumbnails -->
            <?php if (count($images) > 1): ?>
            <div class="flex gap-2 mt-3">
                <?php foreach ($images as $i => $img): ?>
                <?php
                    $imgColor = '';
                    $imgFlavor = '';
                    $imgBase = strtolower(trim(preg_replace('/[^a-z0-9]+/i', ' ', pathinfo($img['image_filename'], PATHINFO_FILENAME))));

                    foreach ($vapeKitColors as $clr) {
                        $clrNorm = strtolower(trim(preg_replace('/[^a-z0-9]+/i', ' ', $clr)));
                        if ($imgBase !== '' && $clrNorm !== '' && (str_contains($imgBase, $clrNorm) || str_contains($clrNorm, $imgBase))) {
                            $imgColor = $clr;
                            break;
                        }
                    }

                    foreach ($disposableFlavors as $flv) {
                        $flvNorm = strtolower(trim(preg_replace('/[^a-z0-9]+/i', ' ', $flv)));
                        if ($imgBase !== '' && $flvNorm !== '' && (str_contains($imgBase, $flvNorm) || str_contains($flvNorm, $imgBase))) {
                            $imgFlavor = $flv;
                            break;
                        }
                    }
                ?>
                <button type="button"
                        data-full-src="<?= base_url('uploads/products/' . esc($img['image_filename'])) ?>"
                        data-filename="<?= esc($img['image_filename']) ?>"
                        data-color="<?= esc($imgColor) ?>"
                        data-flavor="<?= esc($imgFlavor) ?>"
                        class="thumb-btn w-16 h-16 border-2 hover:border-black transition-colors overflow-hidden flex-shrink-0 <?= ($primaryImg && $img['image_id'] === $primaryImg['image_id']) ? 'border-black' : 'border-gray-200' ?>">
                    <img src="<?= base_url('uploads/products/' . esc($img['image_filename'])) ?>"
                         alt="Thumbnail <?= $i + 1 ?>"
                         class="w-full h-full object-cover">
                </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- ══ RIGHT: Product Info ═══════════════════════════════════════ -->
        <div class="flex flex-col">

            <!-- Brand -->
            <?php if (!empty($product['brand'])): ?>
                <p class="text-[10px] uppercase font-bold text-gray-400 tracking-widest"><?= esc($product['brand']) ?></p>
            <?php endif; ?>

            <!-- Name -->
            <h1 class="text-2xl sm:text-3xl font-extrabold uppercase tracking-tight mt-1"><?= esc($product['item_name']) ?></h1>

            <!-- Category -->
            <p class="text-[10px] uppercase font-bold text-gray-400 tracking-widest mt-2">
                <?= esc($product['category_name'] ?? '') ?>
            </p>

            <!-- Price -->
            <p class="text-2xl font-black mt-4">₱<?= number_format($product['price'], 2) ?></p>

            <!-- Stock -->
            <?php if ($product['status'] === 'out_of_stock'): ?>
                <p class="text-xs font-bold text-red-600 uppercase tracking-wider mt-2">Out of Stock</p>
            <?php elseif ($product['status'] === 'low_stock'): ?>
                <p class="text-xs font-bold text-yellow-600 uppercase tracking-wider mt-2"><?= (int) $product['stock'] ?> left — Low Stock</p>
            <?php else: ?>
                <p class="text-xs font-bold text-green-700 uppercase tracking-wider mt-2"><?= (int) $product['stock'] ?> in stock</p>
            <?php endif; ?>

            <!-- Divider -->
            <div class="border-t border-gray-300 my-5"></div>

            <!-- ── Category-specific details ─────────────────────────── -->

            <?php if (!empty($product['eliquid_details'])): ?>
                <?php $el = $product['eliquid_details']; ?>
                <div class="space-y-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">E-Liquid Details</p>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-2">
                        <?php if (!empty($el['ml'])): ?>
                        <div>
                            <p class="text-[9px] uppercase font-bold text-slate-800 tracking-widest">Volume</p>
                            <p class="text-sm font-bold"><?= esc($el['ml']) ?>ml</p>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($el['flavor'])): ?>
                        <div>
                            <p class="text-[9px] uppercase font-bold text-slate-800 tracking-widest">Flavor</p>
                            <p class="text-sm font-bold"><?= esc($el['flavor']) ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($el['nicotine_strength'])): ?>
                        <div class="col-span-2">
                            <p class="text-[9px] uppercase font-bold text-slate-800 tracking-widest mb-1">Nicotine Strength</p>
                            <?php $eliquidNicotineList = array_values(array_filter(array_map('trim', explode(',', $el['nicotine_strength'])))); ?>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($eliquidNicotineList as $nic): ?>
                                    <span class="inline-flex items-center bg-gray-100 text-gray-700 text-[10px] font-bold uppercase px-2.5 py-1 rounded-sm">
                                        <?= esc($nic) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="selectedNicotine" value="<?= esc($eliquidNicotineList[0] ?? '') ?>">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="border-t border-gray-300 my-5"></div>
            <?php endif; ?>

            <?php if (!empty($product['disposable_details'])): ?>
                <?php $dp = $product['disposable_details']; ?>
                <div class="space-y-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Disposable Details</p>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-2">
                        <?php if (!empty($dp['puff_count'])): ?>
                        <div>
                            <p class="text-[9px] uppercase font-bold text-slate-800 tracking-widest">Puff Count</p>
                            <p class="text-sm font-bold"><?= esc($dp['puff_count']) ?> puffs</p>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($dp['flavor'])): ?>
                        <div class="col-span-2">
                            <p class="text-[9px] uppercase font-bold text-slate-800 tracking-widest mb-1">Flavor(s)</p>
                            <?php $disposableFlavorList = array_values(array_filter(array_map('trim', explode(',', $dp['flavor'])))); ?>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($disposableFlavorList as $flv): ?>
                                    <span class="inline-flex items-center bg-gray-100 text-gray-700 text-[10px] font-bold uppercase px-2.5 py-1 rounded-sm">
                                        <?= esc($flv) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="selectedFlavorDisposable" value="<?= esc($disposableFlavorList[0] ?? '') ?>">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="border-t border-gray-300 my-5"></div>
            <?php endif; ?>

            <?php if (!empty($product['vapekit_details'])): ?>
                <?php $vk = $product['vapekit_details']; ?>
                <div class="space-y-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Vape Kit Details</p>
                    <?php if (!empty($vk['color'])): ?>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-800 tracking-widest mb-1">Color(s)</p>
                        <?php $vapeKitColorList = array_values(array_filter(array_map('trim', explode(',', $vk['color'])))); ?>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($vapeKitColorList as $clr): ?>
                                <span class="inline-flex items-center bg-gray-100 text-gray-700 text-[10px] font-bold uppercase px-2.5 py-1 rounded-sm">
                                    <?= esc($clr) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="selectedColor" value="<?= esc($vapeKitColorList[0] ?? '') ?>">
                    </div>
                    <?php endif; ?>
                </div>
                <div class="border-t border-gray-300 my-5"></div>
            <?php endif; ?>

            <!-- Quantity & Reserve -->
            <?php if ($product['status'] === 'out_of_stock'): ?>
                <div class="pt-5">
                    <button disabled class="w-full text-xs uppercase font-bold bg-gray-200 text-gray-400 py-3.5 cursor-not-allowed tracking-wider">
                        Out of Stock
                    </button>
                </div>
            <?php else: ?>
                <div class="flex items-center gap-4 pt-5">
                    <p class="text-[10px] uppercase font-bold tracking-widest">Qty</p>
                    <div class="flex items-center border border-gray-200">
                        <button type="button" id="qtyMinus" class="w-10 py-2.5 text-sm text-center hover:bg-gray-100 transition-colors">−</button>
                        <input type="number" id="qtyInput" value="1" min="1" max="<?= (int) $product['stock'] ?>"
                               class="w-10 text-center text-sm font-bold border-x border-gray-200 py-2.5 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button" id="qtyPlus" class="w-10 py-2.5 text-sm text-center hover:bg-gray-100 transition-colors">+</button>
                    </div>
                </div>
                <div class="pt-4">
                    <button id="reserveBtn"
                            class="w-full text-xs uppercase font-bold bg-black text-white py-3.5 hover:bg-gray-800 btn-transition tracking-wider"
                            data-product-id="<?= $product['product_id'] ?>">
                        Reserve Now
                    </button>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- ══ Description (full-width below grid) ═══════════════════════ -->
    <?php if (!empty($product['description'])): ?>
    <div class="mt-10 border-t border-gray-300 pt-8">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Description</p>
        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap max-w-3xl"><?= esc($product['description']) ?></p>
    </div>
    <?php endif; ?>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-12 border-t border-gray-200 pt-8">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-6">Related Products</p>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <?php foreach ($relatedProducts as $r): ?>
            <a href="<?= base_url('customer/product/' . $r['product_id']) ?>" class="group border border-gray-200 p-3 hover:shadow-lg transition-shadow bg-white block">
                <div class="product-image-container bg-gray-50 mb-3 relative overflow-hidden">
                    <?php if ($r['status'] === 'low_stock'): ?>
                        <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[8px] px-2 py-0.5 uppercase font-bold z-10">Low Stock</span>
                    <?php endif; ?>
                    <img src="<?= !empty($r['item_image']) ? base_url('uploads/products/' . esc($r['item_image'])) : 'https://placehold.co/400x400/e5e7eb/9ca3af?text=No+Image' ?>"
                         alt="<?= esc($r['item_name']) ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <h3 class="text-[11px] font-bold uppercase truncate text-center" title="<?= esc($r['item_name']) ?>"><?= esc($r['item_name']) ?></h3>
                <?php if (!empty($r['brand'])): ?>
                    <p class="text-[9px] text-gray-400 uppercase truncate text-center"><?= esc($r['brand']) ?></p>
                <?php endif; ?>
                <p class="text-sm font-black mt-1 text-center">₱<?= number_format($r['price'], 2) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Thumbnail active state + Vape Kit color sync
const mainImage = document.getElementById('mainImage');
const thumbButtons = Array.from(document.querySelectorAll('.thumb-btn'));
const selectedColor = document.getElementById('selectedColor');
const selectedFlavorDisposable = document.getElementById('selectedFlavorDisposable');

function normalizeToken(value) {
    return String(value || '')
        .replace(/\.[^.]+$/, '')
        .replace(/[^a-z0-9]+/gi, ' ')
        .trim()
        .toLowerCase();
}

function setActiveThumb(btn) {
    if (!btn || !mainImage) return;

    thumbButtons.forEach(b => {
        b.classList.remove('border-black');
        b.classList.add('border-gray-200');
    });

    btn.classList.remove('border-gray-200');
    btn.classList.add('border-black');
    mainImage.src = btn.dataset.fullSrc || mainImage.src;
}

thumbButtons.forEach(btn => {
    btn.addEventListener('click', function () {
        setActiveThumb(this);

        const color = (this.dataset.color || '').trim();
        if (selectedColor && color) {
            selectedColor.value = color;
        }

        const flavor = (this.dataset.flavor || '').trim();
        if (selectedFlavorDisposable && flavor) {
            selectedFlavorDisposable.value = flavor;
        }
    });
});

// Quantity controls
const qtyInput = document.getElementById('qtyInput');
const qtyMinus = document.getElementById('qtyMinus');
const qtyPlus = document.getElementById('qtyPlus');
if (qtyInput) {
    const maxQty = parseInt(qtyInput.max) || 99;
    qtyMinus?.addEventListener('click', () => { qtyInput.value = Math.max(1, parseInt(qtyInput.value) - 1); });
    qtyPlus?.addEventListener('click', () => { qtyInput.value = Math.min(maxQty, parseInt(qtyInput.value) + 1); });
    qtyInput.addEventListener('change', () => { qtyInput.value = Math.max(1, Math.min(maxQty, parseInt(qtyInput.value) || 1)); });
}

// Reserve button
const reserveBtn = document.getElementById('reserveBtn');
const shouldShowLastItemNotice = <?= ((int) ($product['stock'] ?? 0) === 1 && ($product['status'] ?? '') !== 'out_of_stock') ? 'true' : 'false' ?>;
if (reserveBtn) {
    reserveBtn.addEventListener('click', async function () {
        if (shouldShowLastItemNotice) {
            const prompt = await Swal.fire({
                icon: 'warning',
                title: 'Last Item Notice',
                html: `
                    <div class="text-left space-y-2 text-sm">
                        <p><strong>This is the last stock for this item.</strong> Please note that <strong>refunds are not allowed</strong>.</p>
                        <p>If the item is damaged, you may choose to:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Replace it with another product, or</li>
                            <li>Wait for the next available stock.</li>
                        </ul>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#111827',
                cancelButtonColor: '#dc2626'
            });

            if (!prompt.isConfirmed) return;
        }

        const productId = this.dataset.productId;
        const csrf = getCsrf();
        this.disabled = true;
        this.textContent = '...';

        fetch('<?= base_url('cart/add') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf.value
            },
            body: `product_id=${productId}&qty=${encodeURIComponent(document.getElementById('qtyInput')?.value || 1)}&${csrf.name}=${encodeURIComponent(csrf.value)}&flavor=${encodeURIComponent(document.getElementById('selectedFlavorDisposable')?.value || '')}&nicotine=${encodeURIComponent(document.getElementById('selectedNicotine')?.value || '')}&color=${encodeURIComponent(document.getElementById('selectedColor')?.value || '')}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Fly-to-cart animation
                const mainImg = document.getElementById('mainImage');
                const cartBtn = document.getElementById('openCartDrawer');
                if (mainImg && cartBtn) {
                    const imgRect  = mainImg.getBoundingClientRect();
                    const cartRect = cartBtn.getBoundingClientRect();
                    const clone = document.createElement('img');
                    clone.src = mainImg.src;
                    Object.assign(clone.style, {
                        position:     'fixed',
                        left:         imgRect.left + imgRect.width / 2 - 30 + 'px',
                        top:          imgRect.top  + imgRect.height / 2 - 30 + 'px',
                        width:        '60px',
                        height:       '60px',
                        objectFit:    'cover',
                        borderRadius: '10%',
                        zIndex:       '9999',
                        opacity:      '1',
                        transition:   'all 2s cubic-bezier(0.25, 1, 0.5, 1)',
                        pointerEvents:'none',
                        border:       '2px solid #000000'
                    });
                    document.body.appendChild(clone);
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        Object.assign(clone.style, {
                            left:    cartRect.left + cartRect.width / 2 - 10 + 'px',
                            top:     cartRect.top  + cartRect.height / 2 - 10 + 'px',
                            width:   '20px',
                            height:  '20px',
                            opacity: '0'
                        });
                    }));
                    clone.addEventListener('transitionend', () => {
                        clone.remove();
                        cartBtn.classList.add('scale-125');
                        setTimeout(() => cartBtn.classList.remove('scale-125'), 300);
                    }, { once: true });
                }

                reserveBtn.textContent = 'Reserved!';
                reserveBtn.classList.replace('bg-black', 'bg-green-700');
                if (typeof updateCartBadge === 'function') updateCartBadge(data.cart_count);
                setTimeout(() => {
                    reserveBtn.textContent = 'Reserve Now';
                    reserveBtn.classList.replace('bg-green-700', 'bg-black');
                    reserveBtn.disabled = false;
                }, 2000);
            } else {
                alert(data.message);
                reserveBtn.textContent = 'Reserve Now';
                reserveBtn.disabled = false;
            }
        })
        .catch(() => {
            reserveBtn.textContent = 'Reserve Now';
            reserveBtn.disabled = false;
        });
    });
}
</script>
<?= $this->endSection() ?>
