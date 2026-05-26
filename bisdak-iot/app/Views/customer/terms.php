<?= $this->extend('layouts/web_main') ?>

<?= $this->section('title') ?>Terms &amp; Conditions<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="max-w-5xl mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
        <div class="px-6 sm:px-10 py-8 sm:py-10 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <p class="text-[10px] sm:text-xs uppercase tracking-[0.3em] text-gray-400 mb-3">Policies</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#1a1a1a] uppercase italic">
                Terms &amp; Conditions
            </h1>
            <p class="mt-4 text-sm sm:text-base text-gray-500 max-w-2xl leading-relaxed">
                These terms outline the rules for using the Bisdak Vape Shop website and services.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
            <div class="lg:col-span-2 px-6 sm:px-10 py-8 space-y-8">
                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Use of the Website</h2>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of others.</p>
                        <p>All product details, pricing, and availability are subject to change without prior notice.</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Orders and Purchases</h2>
                    <ul class="space-y-2 text-sm text-gray-600 list-disc pl-5 leading-relaxed">
                        <li>Placing an order does not guarantee availability until it is confirmed by the shop.</li>
                        <li>We reserve the right to cancel or refuse any order if necessary.</li>
                        <li>Customers must provide accurate contact and delivery information where applicable.</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Product Information</h2>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>We make every effort to keep product descriptions and images accurate, but minor differences may occur.</p>
                        <p>Customers are responsible for checking product compatibility and age requirements before purchase.</p>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-[#1a1a1a] mb-3">Limitation of Liability</h2>
                    <div class="space-y-3 text-sm text-gray-600 leading-relaxed">
                        <p>The shop is not liable for damages resulting from misuse of products or from inaccurate information provided by users.</p>
                        <p>By using the website, you acknowledge that all content is provided as-is and may be updated at any time.</p>
                    </div>
                </div>
            </div>

            <aside class="bg-gray-50 px-6 sm:px-8 py-8 border-t lg:border-t-0 lg:border-l border-gray-100">
                <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.25em] text-gray-400 mb-2">Questions?</p>
                    <h3 class="text-xl font-bold text-[#1a1a1a]">Visit the shop</h3>
                    <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                        If you need clarification about these terms, please contact the staff in-store for assistance.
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