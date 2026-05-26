<!-- BEGIN: Inquiry Form Section -->
<section class="py-16 px-4 max-w-7xl mx-auto">
    <div class="bg-black text-white p-8 md:p-16 flex flex-col md:flex-row gap-12 items-center">

        <!-- Left: Copy -->
        <div class="md:w-1/2">
            <h2 class="text-4xl font-black uppercase mb-4 leading-tight">
                Naay pangutana?<br />Inquire na, bai!
            </h2>
            <p class="text-gray-400 text-sm mb-8">
                Wala nimo makita ang imong gipangita? Or gusto nimo i-check ang stock?
                Submit lang imong inquiry dire, tubagon ka namo dayon.
            </p>
            <ul class="space-y-3 text-sm">
                <li class="flex items-center space-x-2">
                    <span class="text-green-500">✓</span>
                    <span>Pas pas nga response time</span>
                </li>
                <li class="flex items-center space-x-2">
                    <span class="text-green-500">✓</span>
                    <span>Direct communication with our staff</span>
                </li>
                <li class="flex items-center space-x-2">
                    <span class="text-green-500">✓</span>
                    <span>Exclusive stock alerts</span>
                </li>
            </ul>
        </div>

        <!-- Right: Form -->
        <div class="md:w-1/2 w-full bg-white p-6 md:p-10">
            <form action="<?= base_url('inquiry/submit') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Full Name</label>
                        <input
                            class="w-full text-black p-3 input-bisdak text-sm"
                            placeholder="Juan Dela Cruz"
                            type="text"
                            name="full_name"
                            required />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Phone Number</label>
                        <input
                            class="w-full text-black p-3 input-bisdak text-sm"
                            placeholder="09123456789"
                            type="text"
                            name="phone"
                            required />
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Inquiry Type</label>
                    <select class="w-full text-black p-3 input-bisdak text-sm" name="inquiry_type">
                        <option value="general">General Inquiry</option>
                        <option value="stock">Stock Check</option>
                        <option value="bulk">Bulk Order</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Message</label>
                    <textarea
                        class="w-full text-black p-3 input-bisdak text-sm"
                        placeholder="Unsa imong pangutana?"
                        rows="4"
                        name="message"
                        required></textarea>
                </div>

                <button
                    class="w-full bg-black text-white font-bold uppercase tracking-widest py-4 text-xs hover:bg-gray-800 btn-transition"
                    type="submit">
                    Submit Inquiry
                </button>
            </form>
        </div>

    </div>
</section>
<!-- END: Inquiry Form Section -->