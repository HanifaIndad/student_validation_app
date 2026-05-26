<!-- BEGIN: Main Footer -->
<footer class="bg-white border-t border-gray-200 pt-16 pb-8 px-4">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">

        <!-- Info Column -->
        <div>
            <div class="text-xl font-extrabold tracking-tighter uppercase mb-6">
                Bisdak Vape <span class="bg-black text-white px-1">Shop</span>
            </div>
            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                Solid nga supply sa mga vapers sa Sugbo. Next gen quality, affordable prices, Bisdak vibes.
            </p>
            <div class="flex space-x-4">
                <a class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-black hover:text-white btn-transition" href="#">
                    <span class="text-xs">F</span>
                </a>
                <a class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-black hover:text-white btn-transition" href="#">
                    <span class="text-xs">IG</span>
                </a>
            </div>
        </div>

        <!-- Information Links -->
        <div>
            <h4 class="text-[10px] uppercase font-black tracking-widest mb-6">Information</h4>
            <ul class="text-xs text-gray-600 space-y-4">
                <li><a class="hover:text-black" href="<?= base_url('customer/reservations') ?>">Reservation History</a></li>
                <li><a class="hover:text-black" href="<?= base_url('refund-policy') ?>">Refund Policy</a></li>
                <li><a class="hover:text-black" href="<?= base_url('terms') ?>">Terms &amp; Conditions</a></li>
            </ul>
        </div>

        <!-- Shop Links -->
        <div>
            <h4 class="text-[10px] uppercase font-black tracking-widest mb-6">Shop</h4>
            <ul class="text-xs text-gray-600 space-y-4">
                <li><a class="hover:text-black" href="<?= base_url('pod-kits') ?>">Pod Kits</a></li>
                <li><a class="hover:text-black" href="<?= base_url('e-juice') ?>">Vape Juice</a></li>
                <li><a class="hover:text-black" href="<?= base_url('disposable') ?>">Disposable Devices</a></li>
            </ul>
        </div>

        <!-- Contact Us -->
        <div>
            <h4 class="text-[10px] uppercase font-black tracking-widest mb-6">Contact Us</h4>
            <ul class="text-xs text-gray-500 space-y-4">
                <li class="flex items-start space-x-2">
                    <span class="font-bold text-black">Email:</span>
                    <a href="mailto:bisdakvapeshop@gmail.com" class="hover:text-black">bisdakvapeshop@gmail.com</a>
                </li>
                <li class="flex items-start space-x-2">
                    <span class="font-bold text-black">Phone:</span>
                    <a href="tel:+639000000000" class="hover:text-black">+63 947 579 8243</a>
                </li>
                <li class="flex items-start space-x-2">
                    <span class="font-bold text-black">Address:</span>
                    <span>Claro M. Recto Ave, Cagayan De Oro City, 9000 Misamis Oriental </span>
                </li>
            </ul>
        </div>

    </div>

    <!-- Bottom Copyright -->
    <div class="max-w-7xl mx-auto pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center text-[10px] text-gray-400 uppercase tracking-widest font-bold">
        <p>© <?= date('Y') ?> Bisdak Vape Shop. Built with local pride.</p>
        <div class="flex space-x-6 mt-4 md:mt-0">
            <a class="hover:text-black" href="<?= base_url('privacy') ?>">Privacy Policy</a>
            <a class="hover:text-black" href="<?= base_url('terms') ?>">Terms of Service</a>
        </div>
    </div>
</footer>
<!-- END: Main Footer -->