<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= $title ?? 'Bisdak Vape Shop - Admin Dashboard' ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bangers&amp;family=Orbitron:wght@400;700;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1a1a1a",
                        "emerald": { "500": "#10b981", "600": "#059669", "50": "#ecfdf5" },
                        "background-light": "#f5f5f5",
                        "background-dark": "#ffffff",
                        "card-dark": "#ffffff",
                        "neon-purple": "#1a1a1a",
                        "neon-green": "#10b981",
                        "neon-blue": "#1a1a1a",
                        "neon-orange": "#ef4444",
                        "gritty-gray": "#f3f4f6",
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"],
                        "brand": ["Inter", "sans-serif"],
                        "accent": ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "6px",
                        "lg": "8px",
                        "xl": "12px",
                        "full": "9999px",
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        :root {
            --neon-shadow-purple: none;
            --neon-shadow-green:  none;
            --neon-shadow-blue:   none;
        }
        body {
            font-family: "Inter", sans-serif;
            background: #f5f5f5;
        }
        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
        }
        .sidebar-item.active {
            background-color: #10b981;
            color: #ffffff;
            border-radius: 8px;
        }
        .sidebar-item.active .material-symbols-outlined,
        .sidebar-item.active span {
            color: #ffffff !important;
        }
        .glitch-text   { text-shadow: none; }
        .gritty-border { border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .neon-text-green  { text-shadow: none; }
        .neon-text-purple { text-shadow: none; }

        @media (min-width: 1024px) {
            body.sidebar-collapsed #sidebar {
                width: 0 !important;
                min-width: 0 !important;
                transform: translateX(-100%);
                border-right-width: 0;
                overflow: hidden;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<!--
    Layout structure:
    • Mobile  (<lg): sidebar is off-canvas (fixed, slides in). Main takes full width.
    • Desktop (lg+): sidebar is sticky inline. Main sits beside it via flex.
-->

<body class="bg-background-light text-gray-700 min-h-screen flex">

    <!-- Sidebar (includes its own backdrop + open/close JS) -->
    <?= view('layouts/components/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>

    <!--
        Main wrapper.
        On mobile  it fills the whole viewport width (sidebar is off-canvas).
        On desktop it takes remaining space next to the sticky sidebar.
    -->
    <main class="flex-1 min-w-0 overflow-y-auto bg-transparent">
        <!-- Header (includes hamburger button that calls openSidebar()) -->
        <?= view('layouts/components/header') ?>

        <!-- Page content -->
        <div class="p-4 sm:p-5 max-w-7xl mx-auto space-y-5">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <script>
        /**
         * Global CSRF fetch interceptor with automatic token rotation.
         */
        (function() {
            let csrfToken = '<?= csrf_hash() ?>';
            const csrfCookieName = '<?= config('Security')->cookieName ?>';
            const csrfHeader = 'X-CSRF-TOKEN';
            const nativeFetch = window.fetch.bind(window);

            function readCookie(name) {
                const key = name + '=';
                const chunks = document.cookie ? document.cookie.split(';') : [];
                for (const chunk of chunks) {
                    const part = chunk.trim();
                    if (part.startsWith(key)) {
                        return decodeURIComponent(part.substring(key.length));
                    }
                }
                return '';
            }

            window.fetch = async function(resource, options = {}) {
                const method = (options.method || 'GET').toUpperCase();

                if (method === 'POST') {
                    // Prefer the latest CSRF cookie so requests stay valid even
                    // when other endpoints rotate tokens without JSON payloads.
                    const cookieToken = readCookie(csrfCookieName);
                    if (cookieToken) {
                        csrfToken = cookieToken;
                    }

                    options.headers = Object.assign({
                            [csrfHeader]: csrfToken
                        },
                        options.headers || {}
                    );
                }

                const response = await nativeFetch(resource, options);

                if (method === 'POST') {
                    try {
                        const data = await response.clone().json();
                        if (data && data.csrf_token) csrfToken = data.csrf_token;
                    } catch (_) {
                        /* non-JSON — skip */ }
                }

                return response;
            };
        })();
    </script>

    <?= $this->renderSection('scripts') ?>
</body>

</html>