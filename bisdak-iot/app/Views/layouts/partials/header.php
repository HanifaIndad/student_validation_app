<!-- BEGIN: Main Header -->
<header class="border-b border-gray-100 sticky top-0 bg-white z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col items-center">

        <!-- Logo & Icon Row -->
        <div class="w-full flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <img src="<?= base_url('image/logo.jpg') ?>" alt="Bisdak Vape Shop" class="w-10 h-10 rounded-full object-cover">
                <div class="text-2xl font-extrabold tracking-tighter uppercase">
                    Bisdak Vape <span class="bg-black text-white px-1">Shop</span>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="relative w-64">
                    <form id="searchForm" method="GET" action="<?= base_url('customer/search') ?>">
                        <div class="relative">
                            <input
                                type="text"
                                name="q"
                                id="searchInput"
                                placeholder="Search products..."
                                class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-black transition-colors"
                                autocomplete="off" />
                            <button
                                type="submit"
                                aria-label="Search"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Live search results dropdown -->
                        <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-300 rounded-lg shadow-lg hidden max-h-96 overflow-y-auto z-[100]">
                            <!-- Results will be populated here by JavaScript -->
                        </div>
                    </form>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <?php if (session()->get('logged_in')): ?>
                    <!-- Logged in: account + logout -->
                    <a aria-label="Account" class="inline-flex items-center gap-1.5 text-black hover:text-gray-600" href="<?= base_url('customer/account') ?>">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="text-[10px] uppercase font-bold tracking-widest">Profile</span>
                    </a>
                    <a aria-label="Logout" class="inline-flex items-center gap-1.5 text-black hover:text-red-600 btn-transition" href="<?= base_url('logout') ?>">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="text-[10px] uppercase font-bold tracking-widest">Logout</span>
                    </a>
                <?php else: ?>
                    <!-- Guest: signup | login -->
                    <a class="text-black hover:text-gray-600 font-bold text-[10px] uppercase tracking-widest" href="<?= base_url('signup') ?>">
                        Sign Up
                    </a>
                    <span class="text-gray-300 font-light">|</span>
                    <a class="text-black hover:text-gray-600 font-bold text-[10px] uppercase tracking-widest" href="<?= base_url('login') ?>">
                        Login
                    </a>
                <?php endif; ?>

                <?php
                    $cartItems = session()->get('cart') ?? [];
                    $cartCount = array_sum(array_column($cartItems, 'qty'));
                ?>
                <button id="openCartDrawer" aria-label="Cart" class="inline-flex items-center gap-1.5 text-black hover:text-gray-600 relative transition-transform duration-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    <span class="text-[10px] uppercase font-bold tracking-widest">Cart</span>
                    <span id="cartBadge"
                          class="absolute -top-2 -right-2 bg-black text-white text-[9px] font-bold rounded-full w-4 h-4 flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>">
                        <?= $cartCount > 99 ? '99+' : $cartCount ?>
                    </span>
                </button>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex flex-wrap justify-center gap-x-8 gap-y-2 text-[11px] uppercase font-bold tracking-widest text-gray-600">
            <a class="hover:text-black <?= uri_string() === '' || uri_string() === '/' ? 'text-black' : '' ?>" href="<?= base_url('/') ?>">Home</a>
            <a class="hover:text-black <?= uri_string() === 'customer/vape-kits' ? 'text-black' : '' ?>" href="<?= base_url('customer/vape-kits') ?>">Vape Kits</a>
            <a class="hover:text-black <?= uri_string() === 'customer/e-liquids' ? 'text-black' : '' ?>" href="<?= base_url('customer/e-liquids') ?>">E-Liquids</a>
            <a class="hover:text-black <?= uri_string() === 'customer/disposable' ? 'text-black' : '' ?>" href="<?= base_url('customer/disposable') ?>">Disposable Vape</a>
            <a class="hover:text-black <?= uri_string() === 'customer/reservations' ? 'text-black' : '' ?>" href="<?= base_url('customer/reservations') ?>">Reservations</a>
        </nav>

    </div>
</header>
<!-- END: Main Header -->

<script>
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;
    let activeResultIndex = -1;
    let currentResults = [];
    let activeSearchController = null;

    function hideSearchResults() {
        searchResults.classList.add('hidden');
        activeResultIndex = -1;
    }

    function showSearchLoading() {
        searchResults.innerHTML = '<div class="p-4 text-gray-500 text-sm">Searching...</div>';
        searchResults.classList.remove('hidden');
    }

    function renderSearchResults(results) {
        currentResults = results || [];
        activeResultIndex = -1;

        if (currentResults.length === 0) {
            searchResults.innerHTML = '<div class="p-4 text-gray-500 text-sm">No products found</div>';
            searchResults.classList.remove('hidden');
            return;
        }

        searchResults.innerHTML = currentResults.map((product, index) => `
            <a href="${product.url}" data-result-index="${index}" class="search-result-item flex gap-3 p-3 hover:bg-gray-100 border-b border-gray-200 last:border-b-0 transition-colors">
                <img src="${product.image}" alt="${product.name}" class="w-12 h-12 object-cover rounded bg-gray-100" />
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-black truncate">${product.name}</p>
                    <p class="text-xs text-gray-600 font-semibold">${product.price}</p>
                </div>
            </a>
        `).join('');

        searchResults.classList.remove('hidden');
    }

    function highlightActiveResult() {
        const items = searchResults.querySelectorAll('.search-result-item');
        items.forEach((item, idx) => {
            if (idx === activeResultIndex) {
                item.classList.add('bg-gray-100');
            } else {
                item.classList.remove('bg-gray-100');
            }
        });
    }

    // Live search on input
    searchInput?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            if (activeSearchController) {
                activeSearchController.abort();
            }
            hideSearchResults();
            return;
        }

        searchTimeout = setTimeout(() => {
            if (activeSearchController) {
                activeSearchController.abort();
            }

            activeSearchController = new AbortController();
            showSearchLoading();

            fetch(`<?= base_url('customer/live-search') ?>?q=${encodeURIComponent(query)}`, {
                signal: activeSearchController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(r => r.json())
                .then(data => {
                    renderSearchResults(Array.isArray(data.results) ? data.results : []);
                })
                .catch(err => {
                    if (err.name === 'AbortError') return;
                    console.error('Search error:', err);
                    hideSearchResults();
                });
        }, 300);
    });

    // Keyboard navigation for live results
    searchInput?.addEventListener('keydown', function (e) {
        if (searchResults.classList.contains('hidden') || currentResults.length === 0) {
            return;
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeResultIndex = Math.min(currentResults.length - 1, activeResultIndex + 1);
            highlightActiveResult();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeResultIndex = Math.max(0, activeResultIndex - 1);
            highlightActiveResult();
        } else if (e.key === 'Enter' && activeResultIndex >= 0) {
            e.preventDefault();
            window.location.href = currentResults[activeResultIndex].url;
        } else if (e.key === 'Escape') {
            hideSearchResults();
        }
    });

    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#searchForm')) {
            hideSearchResults();
        }
    });

    // Show results when focusing on input
    searchInput?.addEventListener('focus', function() {
        if (this.value.trim().length >= 2 && !searchResults.classList.contains('hidden') && currentResults.length > 0) {
            searchResults.classList.remove('hidden');
        }
    });
</script>