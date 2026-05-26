<!-- ══════════════════════════════════════════
     VOID CART ITEM MODAL
══════════════════════════════════════════ -->
<div id="voidItemModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closeVoidItemModal()"></div>

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-md">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 bg-red-50 border border-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-red-500 text-base">remove_shopping_cart</span>
                    </div>
                    <div>
                        <h3 class="text-[#1a1a1a] font-semibold text-sm">Void Cart Item</h3>
                        <p class="text-gray-400 text-xs">Remove this item and provide a reason</p>
                    </div>
                </div>
                <button onclick="closeVoidItemModal()"
                    class="text-gray-400 hover:text-[#1a1a1a] transition-colors ml-2 flex-shrink-0">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Item preview -->
            <div id="voidItemPreview"
                class="mx-4 sm:mx-6 mt-4 flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl p-3">
                <div id="voidItemImg"
                    class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center">
                    <span class="material-symbols-outlined text-gray-300">inventory_2</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p id="voidItemName" class="text-[#1a1a1a] text-sm font-semibold line-clamp-1">—</p>
                    <div class="flex items-center gap-3 mt-0.5">
                        <span class="text-gray-400 text-xs">Qty: <strong id="voidItemQty"
                                class="text-[#1a1a1a]">—</strong></span>
                        <span class="text-gray-400 text-xs">Subtotal: <strong id="voidItemSubtotal"
                                class="text-emerald-600">—</strong></span>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="p-4 sm:p-6">
                <label class="flex items-start gap-3 cursor-pointer group">
                    <input type="checkbox" id="voidItemConfirm" onchange="onVoidItemReasonChange()"
                        class="mt-0.5 w-4 h-4 accent-red-500 flex-shrink-0 cursor-pointer">
                    <span class="text-gray-500 text-xs leading-relaxed group-hover:text-gray-700 transition-colors">
                        I confirm removing this item from the active cart. Stock will be restored automatically.
                    </span>
                </label>
            </div>

            <!-- Footer -->
            <div class="flex items-center gap-3 px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
                <button onclick="closeVoidItemModal()"
                    class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium transition-all shadow-sm">
                    Cancel
                </button>
                <button id="voidItemConfirmBtn" onclick="confirmVoidItem()" disabled
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-all disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">remove_shopping_cart</span>
                    Void Item
                </button>
            </div>
        </div>
    </div>
</div>
