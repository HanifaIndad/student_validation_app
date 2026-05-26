<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;
use App\Filters\AuthFilter;
use App\Filters\RoleFilter;

class Filters extends BaseFilters
{
    /**
     * @var array<string, class-string|list<class-string>>
     */
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors' => Cors::class,
        'forcehttps' => ForceHTTPS::class,
        'pagecache' => PageCache::class,
        'performance' => PerformanceMetrics::class,
        'auth' => AuthFilter::class,
        'role' => RoleFilter::class,
    ];

    /**
     * @var array{before: list<string>, after: list<string>}
     */
    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    /**
     * @var array{
     *     before: array<string, array{except: list<string>|string}>|list<string>,
     *     after: array<string, array{except: list<string>|string}>|list<string>
     * }
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            'cors',
            'csrf' => [
                'except' => [


                    // Python scanner — posts without a browser session
                    'barcode/queue',

                    // ESP32 load-cell sender
                    'api/shelf',

                    // POS checkout — AJAX/JSON, protected by session role check
                    'cashier/pos/process',

                    // Barcode scan, search, bulk, verify endpoints
                    'cashier/barcode/scan',
                    'cashier/barcode/scan-bulk',
                    'cashier/barcode/verify',
                    'cashier/barcode/search',

                    // Barcode queue polling (Arduino/USB scanner bridge)
                    'barcode/latest',
                    'barcode/*',

                    // Cart AJAX endpoints (session-based, SameSite cookie protected)
                    'cart/add',
                    'cart/remove',
                    'cart/update',
                    'cart/clear',

                    // Reservation status updates (session-protected)
                    'cashier/reservations/status/*',

                    // Inventory restock (session-protected)
                    'cashier/inventory/restock',

                    // Void transaction (session-protected)
                    'cashier/transaction/void',
                    'cashier/transaction/return-damaged',
                    'cashier/pos/void',
                ]
            ],
            // 'invalidchars',
        ],
        'after' => [
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * @var array<string, array<string, list<string>>>
     */
    public array $filters = [];
}