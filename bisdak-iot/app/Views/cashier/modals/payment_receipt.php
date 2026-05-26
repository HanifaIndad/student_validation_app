<!-- ══════════════════════════════════════════
     PAYMENT RECEIPT MODAL
══════════════════════════════════════════ -->
<div id="paymentReceiptModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closePaymentReceipt()"></div>

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-lg">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-500">receipt_long</span>
                    <h3 class="text-[#1a1a1a] font-semibold text-sm sm:text-base">Payment Receipt</h3>
                </div>
                <button onclick="closePaymentReceipt()" class="text-gray-400 hover:text-[#1a1a1a] transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="p-4 sm:p-6 max-h-[70vh] overflow-y-auto bg-gray-50">
                <div id="paymentReceiptPrintArea" class="receipt-paper">
                    <div class="receipt-center">
                        <div class="receipt-strong" style="font-size: 18px; letter-spacing: 2px;">CASH RECEIPT</div>
                        <div class="receipt-strong" style="font-size: 26px; letter-spacing: 1px;">BISDAK VAPE SHOP</div>
                        <div class="receipt-xs">Cagayan de Oro City, Philippines</div>
                        <div class="receipt-xs">+63 925 226 1475</div>
                    </div>

                    <div class="receipt-sep"></div>

                    <div class="receipt-row receipt-xs">
                        <span id="receiptDate">-</span>
                        <span>Cashier: <span id="receiptCashier"><?= esc(session()->get('full_name')) ?></span></span>
                        <span>Inv#: <span id="receiptRef">-</span></span>
                    </div>

                    <div class="receipt-row receipt-xs" style="margin-top: 4px;">
                        <span>Customer: <span id="receiptCustomer">Walk-in Customer</span></span>
                    </div>

                    <div class="receipt-row receipt-xs" style="margin-top: 4px;">
                        <span>Method: <span id="receiptMethod">-</span></span>
                        <span>Items: <span id="receiptTotalItems">0</span></span>
                    </div>

                    <div class="receipt-sep"></div>

                    <div id="receiptItemsBody"></div>

                    <div class="receipt-sep"></div>

                    <div class="receipt-row"><span>Sub Total</span><span id="receiptSubTotal">P 0.00</span></div>
                    <div class="receipt-row"><span>Tax 12%</span><span id="receiptTax">P 0.00</span></div>
                    <div class="receipt-row receipt-strong" style="font-size:16px;"><span>TOTAL</span><span id="receiptTotal">P 0.00</span></div>

                    <div class="receipt-sep"></div>

                    <div class="receipt-row"><span>Cash</span><span id="receiptPayment">P 0.00</span></div>
                    <div class="receipt-row receipt-strong"><span>Change</span><span id="receiptChange">P 0.00</span></div>

                    <div class="receipt-footer">********** THANK YOU **********</div>
                </div>
            </div>

            <div class="flex items-center gap-2 px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
                <button onclick="printPaymentReceipt()"
                    class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-2.5 rounded-lg text-sm font-semibold transition-all flex items-center justify-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-base">print</span>
                    Print Receipt
                </button>
                <button onclick="closePaymentReceipt()"
                    class="flex-1 bg-white hover:bg-gray-50 border border-gray-200 text-gray-600 py-2.5 rounded-lg text-sm font-medium transition-all shadow-sm">
                    Next Transaction
                </button>
            </div>
        </div>
    </div>
</div>
