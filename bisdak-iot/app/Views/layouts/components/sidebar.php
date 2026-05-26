<?php $role = session()->get('role'); ?>

<!-- ── Mobile overlay backdrop ── -->
<div id="sidebarBackdrop" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-30 hidden lg:hidden"
    onclick="closeSidebar()"></div>

<!-- ── Sidebar ── -->
<aside id="sidebar" class="fixed lg:sticky top-0 left-0 h-screen w-64 border-r border-gray-800/50 flex flex-col
           bg-[#1a1a1a] z-40
           -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

    <div class="p-4 flex flex-col items-center border-b border-gray-800/50">
        <!-- Close button (mobile only) -->
        <button onclick="closeSidebar()"
            class="lg:hidden absolute top-3 right-3 text-gray-500 hover:text-white transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>

        <div class="mb-3">
            <div class="bg-[#1a1a1a] p-2 rounded-lg flex items-center justify-center">
                <img src="<?= base_url('image/logo.jpg') ?>" alt="Bisdak Vape Shop Logo"
                    class="h-14 w-14 object-contain">
            </div>
        </div>
        <div class="text-center">
            <h1 class="text-base font-extrabold tracking-wide text-white uppercase">Bisdak Vape Shop</h1>
            <p class="text-[11px] text-emerald-500 font-semibold uppercase tracking-widest mt-0.5">
                <?= esc(session()->get('role')) ?></p>
        </div>
    </div>

    <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto">
        <!-- Dashboard -->
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
            href="<?= base_url($role === 'admin' ? 'admin/dashboard' : 'cashier/dashboard') ?>"
            onclick="closeSidebar()">
            <span
                class="material-symbols-outlined <?= ($activeMenu ?? '') === 'dashboard' ? '' : 'text-gray-500 group-hover:text-white' ?>">dashboard</span>
            <span
                class="text-sm font-semibold <?= ($activeMenu ?? '') === 'dashboard' ? '' : 'text-gray-400 group-hover:text-white' ?>">Dashboard</span>
        </a>

        <?php if ($role === 'admin'): ?>
            <!-- Manage Users Dropdown -->
            <div class="group">
                <button
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'staff_management' || ($activeMenu ?? '') === 'customers' ? 'active' : 'hover:bg-white/10 transition-colors' ?>"
                    onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <span
                        class="material-symbols-outlined <?= ($activeMenu ?? '') === 'staff_management' || ($activeMenu ?? '') === 'customers' ? '' : 'text-gray-500 group-hover:text-white' ?>">people</span>
                    <span
                        class="text-sm font-semibold <?= ($activeMenu ?? '') === 'staff_management' || ($activeMenu ?? '') === 'customers' ? '' : 'text-gray-400 group-hover:text-white' ?>">Manage
                        Users</span>
                    <span class="material-symbols-outlined ml-auto text-sm text-gray-500">expand_more</span>
                </button>
                <div class="hidden pl-4 space-y-1 mt-1">
                    <a href="<?= base_url('admin/staff-management') ?>" onclick="closeSidebar()"
                        class="block px-3 py-2 text-sm rounded-lg hover:bg-white/10 transition-colors text-gray-500 hover:text-white">Manage
                        Staff</a>
                    <a href="<?= base_url('admin/customers-management') ?>" onclick="closeSidebar()"
                        class="block px-3 py-2 text-sm rounded-lg hover:bg-white/10 transition-colors text-gray-500 hover:text-white">Customers</a>
                </div>
            </div>

            <!-- Categories -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'categories' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('admin/category-management') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'categories' ? '' : 'text-gray-500 group-hover:text-white' ?>">category</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'categories' ? '' : 'text-gray-400 group-hover:text-white' ?>">Categories</span>
            </a>

            <!-- Manage Items -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'items' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('admin/items') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'items' ? '' : 'text-gray-500 group-hover:text-white' ?>">inventory_2</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'items' ? '' : 'text-gray-400 group-hover:text-white' ?>">Manage
                    Items</span>
            </a>

            <!-- Load Cell Sensors -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'sensors' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('admin/sensors') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'sensors' ? '' : 'text-gray-500 group-hover:text-white' ?>">scale</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'sensors' ? '' : 'text-gray-400 group-hover:text-white' ?>">Load
                    Cell Sensors</span>
            </a>


            <!-- Reports Dropdown -->
            <div class="group">
                <button
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'sales_report' || ($activeMenu ?? '') === 'inventory_report' || ($activeMenu ?? '') === 'damage_reports' ? 'active' : 'hover:bg-white/10 transition-colors' ?>"
                    onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <span
                        class="material-symbols-outlined <?= ($activeMenu ?? '') === 'sales_report' || ($activeMenu ?? '') === 'inventory_report' || ($activeMenu ?? '') === 'damage_reports' ? '' : 'text-gray-500 group-hover:text-white' ?>">analytics</span>
                    <span
                        class="text-sm font-semibold <?= ($activeMenu ?? '') === 'sales_report' || ($activeMenu ?? '') === 'inventory_report' || ($activeMenu ?? '') === 'damage_reports' ? '' : 'text-gray-400 group-hover:text-white' ?>">Reports</span>
                    <span class="material-symbols-outlined ml-auto text-sm text-gray-500">expand_more</span>
                </button>
                <div class="hidden pl-4 space-y-1 mt-1">
                    <a href="<?= base_url('admin/reports/sales') ?>" onclick="closeSidebar()"
                        class="block px-3 py-2 text-sm rounded-lg hover:bg-white/10 transition-colors text-gray-500 hover:text-white">Sales
                        Report</a>
                    <a href="<?= base_url('admin/reports/inventory') ?>" onclick="closeSidebar()"
                        class="block px-3 py-2 text-sm rounded-lg hover:bg-white/10 transition-colors text-gray-500 hover:text-white">Inventory
                        Report</a>
                    <a href="<?= base_url('admin/damage-reports') ?>" onclick="closeSidebar()"
                        class="block px-3 py-2 text-sm rounded-lg hover:bg-white/10 transition-colors text-gray-500 hover:text-white">Damage
                        Reports</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($role === 'cashier'): ?>
            <!-- View Items -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'view_items' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/items') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'view_items' ? '' : 'text-gray-500 group-hover:text-white' ?>">view_list</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'view_items' ? '' : 'text-gray-400 group-hover:text-white' ?>">View
                    Items</span>
            </a>
            <!-- Point of Sale -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'pos' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/pos') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'pos' ? '' : 'text-gray-500 group-hover:text-white' ?>">point_of_sale</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'pos' ? '' : 'text-gray-400 group-hover:text-white' ?>">Point
                    of Sale</span>
            </a>
            <!-- Reservations -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'reservations' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/reservations') ?>" onclick="closeSidebar()">
                <span class="material-symbols-outlined <?= ($activeMenu ?? '') === 'reservations' ? '' : 'text-gray-500 group-hover:text-white' ?>">bookmark</span>
                <span class="text-sm font-semibold <?= ($activeMenu ?? '') === 'reservations' ? '' : 'text-gray-400 group-hover:text-white' ?>">Reservations</span>
            </a>
            <!-- Inventory -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'inventory' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/inventory') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'inventory' ? '' : 'text-gray-500 group-hover:text-white' ?>">inventory_2</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'inventory' ? '' : 'text-gray-400 group-hover:text-white' ?>">Inventory</span>
            </a>
            <!-- Transaction History -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'transactions_history' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/transactions-history') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'transactions_history' ? '' : 'text-gray-500 group-hover:text-white' ?>">history</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'transactions_history' ? '' : 'text-gray-400 group-hover:text-white' ?>">Transaction
                    List</span>
            </a>
            <!-- Sales Report -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'sales_report' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/reports/sales') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'sales_report' ? '' : 'text-gray-500 group-hover:text-white' ?>">analytics</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'sales_report' ? '' : 'text-gray-400 group-hover:text-white' ?>">Sales
                    Report</span>
            </a>
            <!-- Load Cell Sensors -->
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg sidebar-item <?= ($activeMenu ?? '') === 'sensors' ? 'active' : 'hover:bg-white/10 transition-colors' ?> group"
                href="<?= base_url('cashier/sensors') ?>" onclick="closeSidebar()">
                <span
                    class="material-symbols-outlined <?= ($activeMenu ?? '') === 'sensors' ? '' : 'text-gray-500 group-hover:text-white' ?>">scale</span>
                <span
                    class="text-sm font-semibold <?= ($activeMenu ?? '') === 'sensors' ? '' : 'text-gray-400 group-hover:text-white' ?>">Load Cell Sensors</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>

<script>
    const SIDEBAR_STORAGE_KEY = 'bisdak_sidebar_collapsed';

    function updateDesktopSidebarToggleIcon() {
        const icon = document.getElementById('desktopSidebarToggleIcon');
        if (!icon) return;
        icon.textContent = document.body.classList.contains('sidebar-collapsed') ? 'menu' : 'menu_open';
    }

    function applyDesktopSidebarState(collapsed) {
        if (window.innerWidth < 1024) return;
        document.body.classList.toggle('sidebar-collapsed', collapsed);
        updateDesktopSidebarToggleIcon();
    }

    function toggleSidebarDesktop() {
        if (window.innerWidth < 1024) return;
        const collapsed = !document.body.classList.contains('sidebar-collapsed');
        applyDesktopSidebarState(collapsed);
        localStorage.setItem(SIDEBAR_STORAGE_KEY, collapsed ? '1' : '0');
    }

    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebarBackdrop').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebarBackdrop').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const savedState = localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1';
        applyDesktopSidebarState(savedState);
        updateDesktopSidebarToggleIcon();
    });

    // Keep sidebar states sane across breakpoint changes.
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            closeSidebar();
            const savedState = localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1';
            applyDesktopSidebarState(savedState);
            return;
        }

        // Mobile always uses overlay mode.
        document.body.classList.remove('sidebar-collapsed');
        updateDesktopSidebarToggleIcon();
    });
</script>