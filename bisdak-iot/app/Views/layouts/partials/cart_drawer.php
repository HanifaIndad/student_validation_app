<!-- BEGIN: Cart Drawer (Slide-in from right) -->
<div id="cartDrawerOverlay" class="fixed inset-0 bg-black/40 z-[200] hidden transition-opacity duration-300 opacity-0">
</div>

<div id="cartDrawer"
    class="fixed top-0 right-0 h-full w-full max-w-sm bg-white z-[201] shadow-2xl translate-x-full transition-transform duration-300 flex flex-col">

    <!-- Drawer Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="text-xs uppercase font-bold tracking-widest">Your Cart</h2>
        <button id="closeCartDrawer" class="text-gray-400 hover:text-black btn-transition" aria-label="Close cart">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
        </button>
    </div>

    <!-- Drawer Body (scrollable) -->
    <div id="cartDrawerBody" class="flex-1 overflow-y-auto px-6 py-4">
        <!-- Populated via JS -->
    </div>

    <!-- Drawer Footer -->
    <div id="cartDrawerFooter" class="border-t border-gray-100 px-6 py-4 hidden">
        <div class="flex justify-between mb-1">
            <span class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Subtotal</span>
            <span id="drawerSubtotal" class="text-sm font-black">₱0.00</span>
        </div>
        <div class="flex justify-between mb-1">
            <span class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">VAT (12%)</span>
            <span id="drawerTax" class="text-sm font-semibold">₱0.00</span>
        </div>
        <div class="flex justify-between mb-3 border-t border-gray-100 pt-2 mt-2">
            <span class="text-[10px] uppercase tracking-widest text-gray-700 font-bold">Total</span>
            <span id="drawerTotal" class="text-sm font-black">₱0.00</span>
        </div>
        <p class="text-[9px] text-gray-400 uppercase tracking-widest mb-4">Final price confirmed at pick-up.</p>
        <a href="<?= base_url('cart') ?>"
            class="block text-center text-[10px] uppercase font-bold bg-black text-white py-2.5 hover:bg-gray-800 btn-transition mb-2">
            View Full Cart
        </a>
        <button id="drawerClearBtn"
            class="w-full text-[10px] uppercase font-bold border border-gray-300 text-gray-400 py-2 hover:border-red-500 hover:text-red-500 btn-transition">
            Clear Cart
        </button>
    </div>

</div>
<!-- END: Cart Drawer -->