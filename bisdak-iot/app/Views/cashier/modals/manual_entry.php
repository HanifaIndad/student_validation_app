<!-- ══════════════════════════════════════════
     MANUAL ENTRY MODAL
══════════════════════════════════════════ -->
<div id="manualEntryModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closeManualEntry()"></div>

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-md">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden">

            <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div
                        class="w-8 h-8 bg-amber-50 border border-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-amber-500 text-base">edit</span>
                    </div>
                    <div>
                        <h3 class="text-[#1a1a1a] font-semibold text-sm">Reservation Entry</h3>
                        <p class="text-gray-400 text-xs">Enter reservation reference number to load items.</p>
                    </div>
                </div>
                <button onclick="closeManualEntry()" class="text-gray-400 hover:text-[#1a1a1a] transition-colors ml-2">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="p-4 sm:p-6 space-y-4 sm:space-y-5">
                <div>
                    <label class="text-gray-500 text-xs font-medium mb-2 block">Reservation Reference No.</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">bookmark</span>
                        <input type="text" id="manualBarcodeInput" placeholder="e.g. RSV-3F2A9B10 or 3F2A9B10" maxlength="50"
                            class="w-full bg-white border border-gray-200 text-[#1a1a1a] pl-10 pr-4 py-3 rounded-lg focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 transition-all text-sm tracking-widest placeholder:tracking-normal placeholder:text-gray-400 shadow-sm"
                            autocomplete="off">
                    </div>
                    <p id="manualBarcodeHint" class="text-gray-400 text-xs mt-1.5">Type the reservation ref and select a ready-to-pickup reservation.</p>
                </div>

                <div id="manualNoResult" class="hidden">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-500 text-base">search_off</span>
                        <p id="manualNoResultText" class="text-red-600 text-xs font-medium">No product found.</p>
                    </div>
                </div>

                <div id="reservationResult" class="hidden">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg overflow-hidden">
                        <div class="px-3 py-2 bg-emerald-100 border-b border-emerald-200 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-600 text-sm">bookmark</span>
                                <span id="rsvRef" class="font-mono text-xs font-bold text-emerald-700"></span>
                            </div>
                            <span id="rsvStatus" class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-white text-emerald-600 border border-emerald-200"></span>
                        </div>
                        <div class="p-3 space-y-2">
                            <div class="flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="material-symbols-outlined text-sm text-gray-400">person</span>
                                <span id="rsvCustomer" class="font-medium"></span>
                            </div>
                            <div id="rsvPaidInfo" class="hidden rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] text-emerald-700">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold uppercase tracking-wider">Fully Paid</span>
                                    <span id="rsvPaidAt" class="font-mono text-[10px] text-emerald-600"></span>
                                </div>
                            </div>
                            <div id="rsvItemsList" class="space-y-1.5 max-h-36 overflow-y-auto pr-0.5"></div>
                            <div class="border-t border-emerald-200 pt-2 flex justify-between text-xs">
                                <span class="text-gray-500">Reservation Total</span>
                                <span id="rsvTotal" class="font-bold text-emerald-700"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
                <button onclick="closeManualEntry()"
                    class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium transition-all shadow-sm">
                    Cancel
                </button>
                <button id="manualAddBtn" onclick="submitManualBarcode()"
                    class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-all disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2 shadow-sm"
                    disabled>
                    <span class="material-symbols-outlined text-base">shopping_bag</span>
                    Load Reservation
                </button>
            </div>
        </div>
    </div>
</div>
