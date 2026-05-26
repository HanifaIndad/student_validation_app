<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/unauthorized', 'Home::index');


$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('signup', 'AuthController::signup');
$routes->post('signup', 'AuthController::attemptSignup');
$routes->get('logout', 'AuthController::logout');

$routes->get('profile', 'ProfileController::index', ['filter' => 'role:admin,cashier']);
$routes->post('profile/updatePhoto', 'ProfileController::updatePhoto', ['filter' => 'role:admin,cashier']);
$routes->post('profile/updateInfo', 'ProfileController::updateInfo', ['filter' => 'role:admin,cashier']);
$routes->post('profile/changePassword', 'ProfileController::changePassword', ['filter' => 'role:admin,cashier']);
$routes->get('notifications', 'Admin\AdminController::getNotifications', ['filter' => 'role:admin,cashier']);
$routes->post('notifications/mark-read', 'Admin\AdminController::markNotificationsRead', ['filter' => 'role:admin,cashier']);

// ============================================================
// Admin Routes
// ============================================================
$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\AdminController::index');
    $routes->get('sensors', 'Admin\SensorController::manageSensors');
    $routes->get('sensors/live', 'Admin\SensorController::liveData');
    $routes->get('damage-reports', 'Admin\DamageReportsController::damageReports');
    $routes->get('damage-reports/export', 'Admin\DamageReportsController::exportDamageReports');
    $routes->get('reports/sales', 'Admin\SalesReportController::salesReport');
    $routes->get('reports/sales/profit-summary', 'Admin\SalesReportController::profitSummary');
    $routes->get('reports/inventory', 'Admin\InventoryReportController::inventoryReport');

    // User Management
    $routes->get('customers-management', 'Admin\CustomerManagementController::customerManagement');
    $routes->get('customer/view/(:num)', 'Admin\CustomerManagementController::view/$1');
    $routes->post('customer/updateStatus/(:num)', 'Admin\CustomerManagementController::updateStatus/$1');
    // Staff Management
    $routes->get('staff-management', 'Admin\StaffController::staffManagement');
    $routes->post('staff/save', 'Admin\StaffController::save');
    $routes->get('staff/view/(:num)', 'Admin\StaffController::view/$1');
    $routes->post('staff/updateStatus/(:num)', 'Admin\StaffController::updateStatus/$1');

    // Category Management
    $routes->get('categories', 'Admin\CategoryController::manageCategories');
    $routes->get('category-management', 'Admin\CategoryController::categoryManagement');
    $routes->post('category/save', 'Admin\CategoryController::save');
    $routes->post('category/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // Product Management
    $routes->get('items', 'Admin\ProductController::index');
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/add', 'Admin\ProductController::add');
    $routes->get('products/get-products', 'Admin\ProductController::getProducts');
    $routes->get('products/generate-barcode', 'Admin\ProductController::generateBarcode');
    $routes->get('products/check-name', 'Admin\ProductController::checkName');
    $routes->post('products/save', 'Admin\ProductController::save');
    $routes->post('products/update-price', 'Admin\ProductController::updatePrice');
    $routes->post('products/update-image/(:num)', 'Admin\ProductController::updateImage/$1');
    $routes->get('products/price-activity/(:num)', 'Admin\ProductController::priceActivity/$1');
    $routes->get('products/view/(:num)', 'Admin\ProductController::view/$1');

    // Admin: Barcode verification (for product management - check duplicates)
    $routes->post('barcode/verify', 'Cashier\BarcodeController::verify');
    $routes->get('barcode/verify', 'Cashier\BarcodeController::verify');

    // Admin: View transaction history and void transactions
    $routes->post('transactions/void', 'Cashier\POSController::voidTransaction');
    $routes->get('transactions/history', 'Cashier\POSController::getTransactionHistory');

    // Admin: Barcode scan statistics
    $routes->get('barcode/stats', 'Cashier\BarcodeController::getStats');

    // Admin: Reservation lookup for sales source links
    $routes->get('reservations/ref/(:segment)', 'Cashier\ReservationController::findByRef/$1');

    // Notifications
    $routes->get('notifications', 'Admin\AdminController::getNotifications');
});

// ============================================================
// Cashier Routes
// ============================================================
$routes->group('cashier', ['filter' => 'role:cashier'], function ($routes) {
    $routes->get('dashboard', 'Cashier\CashierController::index');
    $routes->get('items', 'Cashier\ItemController::viewItems');
    $routes->get('sensors', 'Cashier\SensorController::manageSensors');
    $routes->get('sensors/live', 'Cashier\SensorController::liveData');

    // POS Routes
    $routes->get('pos', 'Cashier\POSController::pos');
    $routes->get('pos/products', 'Cashier\POSController::getProducts');        // AJAX product cache refresh
    $routes->post('pos/process', 'Cashier\POSController::processTransaction');
    $routes->post('pos/void', 'Cashier\POSController::voidTransaction');
    $routes->get('pos/product/(:num)', 'Cashier\POSController::getProduct/$1');
    $routes->get('pos/history', 'Cashier\POSController::getTransactionHistory');

    // Transaction Routes (used by void modal)
    $routes->get('transaction/(:num)', 'Cashier\POSController::getTransaction/$1'); // Fetch single transaction details
    $routes->post('transaction/void', 'Cashier\POSController::voidTransaction');   // Void a transaction
    $routes->post('transaction/return-damaged', 'Cashier\POSController::processDamagedReturn'); // Damaged product return

    // Barcode Routes
    $routes->post('barcode/scan', 'Cashier\BarcodeController::scan');           // Primary scan
    $routes->get('barcode/scan', 'Cashier\BarcodeController::scan');            // GET scan (for manual entry)
    $routes->post('barcode/scan/bulk', 'Cashier\BarcodeController::scanBulk'); // Bulk scan
    $routes->get('barcode/search', 'Cashier\BarcodeController::search');        // Search by name or barcode
    $routes->get('barcode/stats', 'Cashier\BarcodeController::getStats');       // Scan statistics

    // Arduino Scanner Queue Routes
    $routes->get('barcode/latest', 'Cashier\BarcodeQueueController::latest');   // Browser polls this
    $routes->delete('barcode/latest', 'Cashier\BarcodeQueueController::clear'); // Optional: clear pending scan

    // Inventory
    $routes->get('inventory', 'Cashier\InventoryController::inventory');
    $routes->get('inventory/activity/(:num)', 'Cashier\InventoryController::activity/$1');
    $routes->get('inventory/load-cell', 'Cashier\InventoryController::loadCellReading');
    $routes->post('inventory/restock', 'Cashier\InventoryController::restock');

    // Transactions History
    $routes->get('transactions-history', 'Cashier\TransactionHistoryController::transactionshistory');
    $routes->get('transactions-history/receipt/(:num)', 'Cashier\TransactionHistoryController::receipt/$1');

    // Reports
    $routes->get('reports/sales', 'Cashier\SalesReportController::index');

    // Reservations
    $routes->get('reservations', 'Cashier\ReservationController::index');
    $routes->get('reservations/view/(:num)', 'Cashier\ReservationController::view/$1');
    $routes->post('reservations/status/(:num)', 'Cashier\ReservationController::updateStatus/$1');
    $routes->get('reservation/ref/(:segment)', 'Cashier\ReservationController::findByRef/$1');
});
;

// ============================================================
// Arduino Scanner Route (outside session auth — uses token auth)
// ============================================================
$routes->post('barcode/queue', 'Cashier\BarcodeQueueController::push');

// Shelf load-cell API (outside session auth; used by ESP32)
$routes->post('api/shelf', 'Admin\Api::shelf');
$routes->get('api/latest', 'Admin\Api::latest');


// ============================================================
// Guest Routes (Public - no login required)
// ============================================================
$routes->get('/', 'Customer\CustomerController::homePage');
$routes->get('customer/homepage', 'Customer\CustomerController::homePage');
$routes->get('customer/search', 'Customer\CustomerController::search');
$routes->get('customer/live-search', 'Customer\CustomerController::liveSearch');
$routes->get('customer/vape-kits', 'Customer\VapeKitsController::vapeKits');
$routes->get('customer/e-liquids', 'Customer\EJuiceController::eJuice');
$routes->get('customer/disposable', 'Customer\DisposableController::disposable');
$routes->get('customer/disposable-vapes', 'Customer\DisposableController::disposable');
$routes->get('refund-policy', 'Customer\CustomerController::refundPolicy');
$routes->get('customer/refund-policy', 'Customer\CustomerController::refundPolicy');
$routes->get('terms', 'Customer\CustomerController::terms'); // Added route for terms
$routes->get('customer/terms', 'Customer\CustomerController::terms'); // Added route for customer terms
$routes->get('shop/new', 'Customer\CustomerController::newArrivals');
$routes->get('customer/shop/new', 'Customer\CustomerController::newArrivals');
$routes->get('customer/product/(:num)', 'Customer\CustomerController::productDetail/$1');

// Cart Routes (session-based, accessible to guests and logged-in customers)
$routes->get('cart', 'Customer\CartController::viewCart');
$routes->get('cart/data', 'Customer\CartController::getCartData');
$routes->post('cart/add', 'Customer\CartController::addToCart');
$routes->post('cart/remove', 'Customer\CartController::removeItem');
$routes->post('cart/update', 'Customer\CartController::updateQty');
$routes->post('cart/clear', 'Customer\CartController::clear');

// ============================================================
// Protected Customer Routes (requires login)
// ============================================================
$routes->group('customer', ['filter' => 'role:customer'], function ($routes) {
    $routes->get('account', 'Customer\AccountController::account');
    $routes->post('account/update-info', 'Customer\AccountController::updateInfo');
    $routes->post('account/update-photo', 'Customer\AccountController::updatePhoto');
    $routes->post('account/change-password', 'Customer\AccountController::changePassword');
});

// Reservations (Customer History)
$routes->get('customer/reservations', 'Customer\ReservationHistoryController::index');
$routes->get('customer/reservations/view/(:num)', 'Customer\ReservationHistoryController::view/$1');
$routes->post('customer/reservations/cancel/(:num)', 'Customer\ReservationHistoryController::cancel/$1');

// Reserve route
$routes->get('cart/reserve', 'Customer\CartController::reserve');
$routes->post('cart/reserve', 'Customer\CartController::reserve');
