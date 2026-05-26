<header
    class="h-14 sm:h-16 border-b border-gray-200 flex items-center justify-between px-4 sm:px-8
           bg-white sticky top-0 z-10">

    <!-- Left: hamburger (mobile) + system status -->
    <div class="flex items-center gap-3">
        <!-- Hamburger — only visible below lg -->
        <button onclick="openSidebar()"
            class="lg:hidden flex items-center justify-center w-8 h-8 rounded text-gray-400 hover:text-black hover:bg-gray-100 transition-colors">
            <span class="material-symbols-outlined text-xl">menu</span>
        </button>

        <!-- Sidebar toggle — desktop -->
        <button id="desktopSidebarToggle" onclick="toggleSidebarDesktop()"
            class="hidden lg:flex items-center justify-center w-9 h-9 rounded text-gray-400 hover:text-black hover:bg-gray-100 transition-colors"
            title="Toggle sidebar" aria-label="Toggle sidebar">
            <span id="desktopSidebarToggleIcon" class="material-symbols-outlined text-xl">menu_open</span>
        </button>

        <!-- System Online indicator -->
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest hidden sm:inline">System Online</span>
        </div>
    </div>

    <!-- Right: notifications + user menu -->
    <div class="flex items-center gap-3 sm:gap-4">

        <!-- Notification Bell -->
        <div class="relative">
            <button id="notifBellBtn"
                class="relative flex items-center justify-center w-9 h-9 rounded-lg text-gray-400 hover:text-[#1a1a1a] hover:bg-gray-100 transition-colors">
                <span class="material-symbols-outlined text-xl">notifications</span>
                <span id="notifBadge"
                    class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 flex items-center justify-center bg-red-500 text-white text-[10px] font-bold rounded-full leading-none shadow"></span>
            </button>

            <!-- Notification Dropdown -->
            <div id="notifDropdown"
                class="hidden absolute right-0 mt-2 w-96 bg-white border border-gray-200 rounded-xl shadow-2xl overflow-hidden z-50">

                <!-- Header -->
                <div class="flex items-center justify-between px-5 py-3.5 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-emerald-500 text-lg">notifications_active</span>
                        <h3 class="text-sm font-extrabold text-[#1a1a1a] uppercase tracking-wide">Notifications</h3>
                        <span id="notifCount" class="hidden text-[11px] font-bold text-white bg-emerald-500 rounded-full px-2 py-0.5 leading-none"></span>
                    </div>
                    <button id="markAllReadBtn" class="hidden flex items-center gap-1 text-[11px] font-semibold text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-[13px]">done_all</span>
                        Mark all read
                    </button>
                </div>

                <!-- List -->
                <div id="notifList" class="max-h-[360px] overflow-y-auto divide-y divide-gray-50">
                    <div class="flex flex-col items-center justify-center py-10 text-gray-400 gap-2">
                        <span class="material-symbols-outlined text-4xl text-gray-200">hourglass_empty</span>
                        <p class="text-sm">Loading...</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="border-t border-gray-100 px-5 py-2.5 bg-gray-50">
                    <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest text-center">Only the latest 20 alerts are shown</p>
                </div>
            </div>
        </div>

        <div class="h-8 w-[1px] bg-gray-200 hidden sm:block"></div>

        <div class="relative">
            <?php
            $headerPhoto = !empty(session()->get('profile_image'))
                ? base_url('uploads/profile/' . session()->get('profile_image'))
                : 'https://ui-avatars.com/api/?name=' . urlencode(session()->get('full_name')) . '&size=64&background=1a1a1a&color=fff';
            ?>
            <button id="userMenuButton"
                class="flex items-center gap-2 sm:gap-3 hover:bg-gray-100 p-1.5 sm:p-2 rounded-lg transition-colors">
                <div class="h-8 w-8 rounded-full bg-cover bg-center border border-gray-200 flex-shrink-0"
                    style='background-image: url("<?= $headerPhoto ?>");'></div>
                <span class="hidden sm:flex flex-col items-start max-w-[130px]">
                    <span class="text-sm font-semibold text-black leading-tight truncate w-full">
                        <?= esc(session()->get('first_name')) ?>
                        <?= esc(session()->get('last_name')) ?>
                    </span>
                </span>
                <span class="material-symbols-outlined text-gray-400 text-sm">expand_more</span>
            </button>

            <!-- Dropdown -->
            <div id="userMenuDropdown"
                class="hidden absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden z-50">
                <div class="p-3 border-b border-gray-100 flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-cover bg-center border-2 border-emerald-500 flex-shrink-0"
                         style='background-image: url("<?= $headerPhoto ?>");'></div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-black leading-tight"><?= esc(session()->get('first_name')) ?> <?= esc(session()->get('last_name')) ?></p>
                        <p class="text-xs text-gray-400 truncate mt-0.5"><?= esc(session()->get('email')) ?></p>
                    </div>
                </div>
                <a href="<?= base_url('/profile') ?>"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors group">
                    <span class="material-symbols-outlined text-gray-400 group-hover:text-black text-lg">person</span>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-black">Profile</span>
                </a>
                <a href="<?= base_url('/logout') ?>"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors group">
                    <span class="material-symbols-outlined text-gray-400 group-hover:text-black text-lg">logout</span>
                    <span class="text-sm font-medium text-gray-600 group-hover:text-black">Logout</span>
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.getElementById('userMenuButton');
        const dropdown = document.getElementById('userMenuDropdown');

        button.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
            notifDropdown.classList.add('hidden');
        });

        document.addEventListener('click', function() {
            dropdown.classList.add('hidden');
        });

        // Notification bell
        const notifBtn = document.getElementById('notifBellBtn');
        const notifDropdown = document.getElementById('notifDropdown');
        const notifBadge = document.getElementById('notifBadge');
        const notifCount = document.getElementById('notifCount');
        const notifList = document.getElementById('notifList');

        const markAllBtn = document.getElementById('markAllReadBtn');
        let notifLoaded = false;
        let allNotifKeys = [];

        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.add('hidden');
            notifDropdown.classList.toggle('hidden');
            if (!notifLoaded) loadNotifications();
        });

        notifDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        document.addEventListener('click', function() {
            notifDropdown.classList.add('hidden');
        });

        async function loadNotifications() {
            try {
                const res = await fetch('<?= base_url("notifications") ?>');
                const data = await res.json();

                if (!data.success) throw new Error('Failed');

                notifLoaded = true;
                allNotifKeys = data.notifications.map(n => n.key);
                const unread = data.unreadCount;

                updateBadge(unread);

                const countEl = document.getElementById('notifCount');
                if (data.count > 0) {
                    countEl.textContent = data.count;
                    countEl.classList.remove('hidden');
                } else {
                    countEl.classList.add('hidden');
                }

                if (unread > 0) {
                    markAllBtn.classList.remove('hidden');
                } else {
                    markAllBtn.classList.add('hidden');
                }

                if (data.notifications.length === 0) {
                    notifList.innerHTML = `
                        <div class="flex flex-col items-center justify-center py-12 text-gray-400 gap-3">
                            <span class="material-symbols-outlined text-5xl text-gray-200">check_circle</span>
                            <p class="text-sm font-medium">You're all caught up!</p>
                            <p class="text-xs text-gray-300">No alerts at this time</p>
                        </div>`;
                    return;
                }

                const typeConfig = {
                    danger:  { border: 'border-l-red-400',    icon_bg: 'bg-red-100',    icon_color: 'text-red-500',    badge: 'bg-red-100 text-red-600' },
                    warning: { border: 'border-l-amber-400',  icon_bg: 'bg-amber-100',  icon_color: 'text-amber-500',  badge: 'bg-amber-100 text-amber-600' },
                    info:    { border: 'border-l-emerald-400',icon_bg: 'bg-emerald-100',icon_color: 'text-emerald-500',badge: 'bg-emerald-100 text-emerald-600' },
                    success: { border: 'border-l-blue-400',   icon_bg: 'bg-blue-100',   icon_color: 'text-blue-500',   badge: 'bg-blue-100 text-blue-600' },
                };

                notifList.innerHTML = data.notifications.map(n => {
                    const c = typeConfig[n.type] || typeConfig.warning;
                    const readClass = n.read ? 'opacity-60' : 'bg-white';
                    const dot = !n.read ? `<span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0 mt-1"></span>` : '';

                    return `
                        <div class="notif-item relative flex items-start gap-3 px-4 py-3.5 border-l-4 ${c.border} hover:bg-gray-50 transition-colors cursor-pointer ${readClass}"
                             data-key="${escapeHtml(n.key)}" data-url="${escapeHtml(n.url || '')}">
                            <span class="${c.icon_bg} ${c.icon_color} material-symbols-outlined p-2 rounded-xl text-[18px] flex-shrink-0 leading-none">${escapeHtml(n.icon)}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2 mb-0.5">
                                    <p class="text-sm font-bold text-[#1a1a1a] truncate">${escapeHtml(n.title)}</p>
                                    ${dot}
                                </div>
                                <p class="text-xs text-gray-500 leading-relaxed">${escapeHtml(n.message)}</p>
                            </div>
                        </div>`;
                }).join('');

                // Click handler for individual notifications
                notifList.querySelectorAll('.notif-item').forEach(el => {
                    el.addEventListener('click', function() {
                        const key = this.dataset.key;
                        const url = this.dataset.url;
                        if (!key) return;
                        markAndRedirect(key, url);
                    });
                });
            } catch (err) {
                notifList.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-10 text-gray-400 gap-2">
                        <span class="material-symbols-outlined text-4xl text-gray-200">wifi_off</span>
                        <p class="text-sm">Failed to load notifications</p>
                    </div>`;
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function markAndRedirect(key, url) {
            try {
                await fetch('<?= base_url("notifications/mark-read") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ keys: [key] })
                });
            } catch (e) {}

            if (url) window.location.href = url;
        }

        function updateBadge(count) {
            if (count > 0) {
                notifBadge.textContent = count > 99 ? '99+' : count;
                notifBadge.classList.remove('hidden');
                notifBadge.classList.add('flex');
            } else {
                notifBadge.classList.add('hidden');
                notifBadge.classList.remove('flex');
            }
        }

        // Mark all as read
        markAllBtn.addEventListener('click', async function(e) {
            e.stopPropagation();
            try {
                await fetch('<?= base_url("notifications/mark-read") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ keys: allNotifKeys })
                });
                updateBadge(0);
                markAllBtn.classList.add('hidden');
                // Dim all items + remove dots
                notifList.querySelectorAll(':scope > div').forEach(el => {
                    el.classList.add('opacity-60');
                    const dot = el.querySelector('.bg-emerald-500.w-2');
                    if (dot) dot.remove();
                });
                markAllBtn.classList.add('hidden');
            } catch (e) {}
        });

        // Auto-load notification count on page load
        (async () => {
            try {
                const res = await fetch('<?= base_url("notifications") ?>');
                const data = await res.json();
                if (data.success) {
                    allNotifKeys = data.notifications.map(n => n.key);
                    updateBadge(data.unreadCount);
                }
            } catch (e) {}
        })();
    });
</script>