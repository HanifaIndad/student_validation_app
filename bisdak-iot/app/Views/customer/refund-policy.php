<?= $this->extend('layouts/web_main') ?>

<?= $this->section('title') ?>Refund Policy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="max-w-5xl mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="px-6 sm:px-10 py-8 sm:py-10 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <p class="text-[10px] sm:text-xs uppercase tracking-[0.3em] text-gray-400 mb-3">Policies</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#1a1a1a] uppercase italic">
                Refund Policy
            </h1>
            <p class="mt-4 text-sm sm:text-base text-gray-500 max-w-2xl leading-relaxed">
                This page explains when refunds are allowed, how product issues are handled, and what customers should do if they need support.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
            <div class="lg:col-span-2 px-6 sm:px-10 py-8 space-y-8">
                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Refund Eligibility</h2>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>Refunds are only considered for items that are defective, incorrect, or received in a damaged condition.</p>
                        <p>We may request proof of purchase, product photos, and a short explanation before reviewing the request.</p>
                        <p>Items that have been opened, used, or altered are generally not eligible for refund unless there is a verified product defect.</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Non-Refundable Cases</h2>
                    <ul class="space-y-2 text-sm text-gray-600 list-disc pl-5 leading-relaxed">
                        <li>Change of mind after purchase</li>
                        <li>Products damaged due to customer misuse</li>
                        <li>Items without proof of purchase</li>
                        <li>Items that are already consumed or partially used</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Return Review Process</h2>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>1. Bring the item and proof of purchase to the shop.</p>
                        <p>2. Our staff will inspect the item and verify the issue.</p>
                        <p>3. If approved, the refund or replacement will be processed according to store policy.</p>
                    </div>
                </div>
            </div>

            <aside class="bg-gray-50 px-6 sm:px-8 py-8 border-t lg:border-t-0 lg:border-l border-gray-100">
                <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.25em] text-gray-400 mb-2">Need help?</p>
                    <h3 class="text-xl font-bold text-[#1a1a1a]">Contact the shop</h3>
                    <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                        If you have questions about a product issue, visit the shop or reach out to our staff for assistance.
                    </p>
                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p><strong class="text-[#1a1a1a]">Store:</strong> Bisdak Vape Shop</p>
                        <p><strong class="text-[#1a1a1a]">Support:</strong> In-store assistance</p>
                    </div>
                    <a href="<?= base_url('/') ?>"
                        class="mt-6 inline-flex items-center justify-center w-full bg-black text-white px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition-colors">
                        Back to Home
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>
<?= $this->endSection() ?>