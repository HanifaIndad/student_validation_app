<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{
    public function getNotifications()
    {
        $productModel = new ProductModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();
        $userId = (int) (session()->get('user_id') ?? 0);
        $readKeys = $this->getReadNotificationKeys($db, $userId);

        $lowStock = $productModel->select('product_id, item_name, stock, low_stock_alert')
            ->where('status', 'low_stock')
            ->orderBy('stock', 'ASC')
            ->findAll(20);

        $outOfStock = $productModel->select('product_id, item_name, stock')
            ->where('status', 'out_of_stock')
            ->orderBy('updated_at', 'DESC')
            ->findAll(20);

        // New customers registered in the last 7 days — queried for admins only
        $recentCustomers = session()->get('role') === 'admin'
            ? $userModel->select('users.id, users.username, users.email, users.created_at')
                ->where('role', 'customer')
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->orderBy('created_at', 'DESC')
                ->findAll(20)
            : [];

        $notifications = [];
        $isAdmin = session()->get('role') === 'admin';

        // New customer notifications — admins only
        foreach ($isAdmin ? $recentCustomers : [] as $c) {
            $detail = $db->table('customer_details')->where('user_id', $c['id'])->get()->getRowArray();
            $name = '';
            if ($detail && (!empty($detail['first_name']) || !empty($detail['last_name']))) {
                $name = trim(($detail['first_name'] ?? '') . ' ' . ($detail['last_name'] ?? ''));
            }
            $displayName = $name ?: $c['username'];
            $ago = $this->timeAgo($c['created_at']);
            $key = 'cust_' . $c['id'];

            $notifications[] = [
                'key'     => $key,
                'id'      => $c['id'],
                'title'   => $displayName,
                'message' => 'New customer — ' . $ago,
                'type'    => 'info',
                'icon'    => 'person_add',
                'read'    => in_array($key, $readKeys),
                'url'     => base_url('admin/customers-management?search=' . urlencode($displayName)),
            ];
        }

        $productUrl = $isAdmin ? 'admin/products' : 'cashier/inventory';

        // New reservation notifications — cashiers only
        if (!$isAdmin) {
            $recentReservations = $db->table('reservations')
                ->select('reservation_id, reservation_ref, customer_name, total_items, status, created_at')
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->orderBy('created_at', 'DESC')
                ->limit(20)
                ->get()->getResultArray();

            foreach ($recentReservations as $rsv) {
                $key = 'rsv_' . $rsv['reservation_id'];
                $ago = $this->timeAgo($rsv['created_at']);
                $notifications[] = [
                    'key'     => $key,
                    'id'      => $rsv['reservation_id'],
                    'title'   => $rsv['customer_name'],
                    'message' => "Reserved {$rsv['total_items']} item(s) — {$ago}",
                    'type'    => 'info',
                    'icon'    => 'bookmark_added',
                    'read'    => in_array($key, $readKeys),
                    'url'     => base_url('cashier/reservations'),
                ];
            }

            // New items added by admin — cashiers only
            $recentProducts = $db->table('products')
                ->select('product_id, item_name, created_at')
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->orderBy('created_at', 'DESC')
                ->limit(20)
                ->get()->getResultArray();

            foreach ($recentProducts as $p) {
                $key = 'newprod_' . $p['product_id'];
                $ago = $this->timeAgo($p['created_at']);

                $notifications[] = [
                    'key'     => $key,
                    'id'      => $p['product_id'],
                    'title'   => $p['item_name'],
                    'message' => "New item added by admin — {$ago}",
                    'type'    => 'success',
                    'icon'    => 'new_releases',
                    'read'    => in_array($key, $readKeys),
                    'url'     => base_url('cashier/inventory?search=' . urlencode($p['item_name'])),
                ];
            }
        }

        // Recent restocks by cashiers (last 7 days) — admin only
        if ($isAdmin) {
            $restockLogs = $db->table('restock_logs')
                ->select('restock_logs.*, products.item_name, CONCAT(sd.first_name, " ", sd.last_name) AS staff_full_name')
                ->join('products', 'products.product_id = restock_logs.product_id', 'left')
                ->join('users', 'users.id = restock_logs.user_id', 'left')
                ->join('staff_details sd', 'sd.user_id = restock_logs.user_id', 'left')
                ->where('restock_logs.created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->orderBy('restock_logs.created_at', 'DESC')
                ->limit(20)
                ->get()->getResultArray();

            foreach ($restockLogs as $log) {
                $key = 'restock_' . $log['id'];
                $ago = $this->timeAgo($log['created_at']);
                $staffName = $log['staff_full_name'] ?? 'Staff';
                $notifications[] = [
                    'key'     => $key,
                    'id'      => $log['product_id'],
                    'title'   => $log['item_name'] ?? 'Unknown Product',
                    'message' => "Restocked +{$log['quantity']} by {$staffName} — {$ago}",
                    'type'    => 'success',
                    'icon'    => 'inventory',
                    'read'    => in_array($key, $readKeys),
                    'url'     => base_url('admin/products?search=' . urlencode($log['item_name'] ?? '')),
                ];
            }
        }

        foreach ($outOfStock as $p) {
            $key = 'oos_' . $p['product_id'];
            $notifications[] = [
                'key'   => $key,
                'id'    => $p['product_id'],
                'title' => $p['item_name'],
                'message' => 'Out of stock',
                'type'  => 'danger',
                'icon'  => 'error',
                'read'  => in_array($key, $readKeys),
                'url'   => base_url($productUrl . '?search=' . urlencode($p['item_name'])),
            ];
        }

        foreach ($lowStock as $p) {
            $key = 'low_' . $p['product_id'];
            $notifications[] = [
                'key'   => $key,
                'id'    => $p['product_id'],
                'title' => $p['item_name'],
                'message' => 'Low stock — ' . $p['stock'] . ' left',
                'type'  => 'warning',
                'icon'  => 'warning',
                'read'  => in_array($key, $readKeys),
                'url'   => base_url($productUrl . '?search=' . urlencode($p['item_name'])),
            ];
        }

        $unreadCount = count(array_filter($notifications, fn($n) => !$n['read']));

        // Unread notifications first
        usort($notifications, fn($a, $b) => $a['read'] <=> $b['read']);

        return $this->response->setJSON([
            'success'       => true,
            'count'         => count($notifications),
            'unreadCount'   => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    public function markNotificationsRead()
    {
        $keys = $this->request->getJSON(true)['keys'] ?? [];
        if (!is_array($keys)) {
            return $this->response->setJSON(['success' => false]);
        }

        // Sanitize keys — only allow alphanumeric + underscore
        $clean = array_filter($keys, fn($k) => preg_match('/^[a-z0-9_]+$/i', $k));
        if (empty($clean)) {
            return $this->response->setJSON(['success' => true]);
        }

        $db = \Config\Database::connect();
        $userId = (int) (session()->get('user_id') ?? 0);

        if ($userId > 0 && $db->tableExists('notification_reads')) {
            $existingRows = $db->table('notification_reads')
                ->select('notification_key')
                ->where('user_id', $userId)
                ->whereIn('notification_key', $clean)
                ->get()
                ->getResultArray();

            $existingKeys = array_column($existingRows, 'notification_key');
            $newKeys = array_values(array_diff($clean, $existingKeys));

            if (!empty($newKeys)) {
                $now = date('Y-m-d H:i:s');
                $rows = array_map(static fn($key) => [
                    'user_id'          => $userId,
                    'notification_key' => $key,
                    'read_at'          => $now,
                    'created_at'       => $now,
                ], $newKeys);

                $db->table('notification_reads')->insertBatch($rows);
            }
        }

        // Keep session mirror for backward compatibility.
        $existing = session()->get('notif_read') ?? [];
        $merged = array_values(array_unique(array_merge($existing, $clean)));
        session()->set('notif_read', $merged);

        return $this->response->setJSON(['success' => true]);
    }

    private function getReadNotificationKeys($db, int $userId): array
    {
        if ($userId > 0 && $db->tableExists('notification_reads')) {
            $rows = $db->table('notification_reads')
                ->select('notification_key')
                ->where('user_id', $userId)
                ->get()
                ->getResultArray();

            return array_column($rows, 'notification_key');
        }

        // Fallback for environments where migration is not yet applied.
        return session()->get('notif_read') ?? [];
    }

    private function timeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);
        if ($diff < 60) return 'just now';
        if ($diff < 3600) return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';
        return floor($diff / 86400) . 'd ago';
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $userModel        = new UserModel();
        $productModel     = new ProductModel();
        $transactionModel = new \App\Models\TransactionModel();
        $db               = \Config\Database::connect();

        // ── Staff ──────────────────────────────────────────────────
        $totalStaff  = $userModel->where('role', 'cashier')->countAllResults();
        $staffOnDuty = $userModel->where('role', 'cashier')->where('is_active', 1)->countAllResults();

        // ── Inventory ──────────────────────────────────────────────
        $totalItems     = $productModel->countAllResults();
        $inStockCount   = $productModel->where('status', 'in_stock')->countAllResults();
        $lowStockCount  = $productModel->where('status', 'low_stock')->countAllResults();
        $outOfStockCount= $productModel->where('status', 'out_of_stock')->countAllResults();

        // ── Customers ──────────────────────────────────────────────
        $totalCustomers = $userModel->where('role', 'customer')->countAllResults();

        // ── Damaged Items ─────────────────────────────────────────
        $damageSummary = $db->table('transactions')
            ->select('COALESCE(SUM(return_items.quantity), 0) AS total_damaged_qty')
            ->join('returns', 'returns.transaction_id = transactions.transaction_id', 'inner')
            ->join('return_items', 'return_items.return_id = returns.return_id', 'inner')
            ->where('returns.type', 'damaged')
            ->get()
            ->getRowArray();
        $damageItemCount = (int) ($damageSummary['total_damaged_qty'] ?? 0);

        // ── Today's Sales ──────────────────────────────────────────
        $today      = date('Y-m-d');
        $dailyRows  = $transactionModel->getDailySales($today);
        $todaySales = 0;
        $todayTxns  = 0;
        $todayItemsSold = 0;
        $todayProfit = $transactionModel->getTotalProfit($today, $today);
        foreach ($dailyRows as $row) {
            $todaySales += (float)$row['total_sales'];
            $todayTxns  += (int)$row['total_transactions'];
            $todayItemsSold += (int) ($row['total_items_sold'] ?? 0);
        }

        // ── This month's sales ─────────────────────────────────────
        $monthStart   = date('Y-m-01');
        $monthEnd     = date('Y-m-d');
        $monthlyRows  = $transactionModel->getSalesReport($monthStart, $monthEnd);
        $monthlySales = array_sum(array_column($monthlyRows, 'total_sales'));

        // ── Recent transactions (last 5) ───────────────────────────
        $recentTransactions = $db->table('transactions t')
            ->select('t.*, 
                 COALESCE(SUM(ti.quantity), 0) - COALESCE(SUM(CASE WHEN ri.condition = "damaged" THEN ri.quantity ELSE 0 END), 0) AS total_items')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'LEFT')
            ->join('return_items ri', 'ri.transaction_item_id = ti.item_id', 'LEFT')
            ->where('t.status', 'completed')
            ->groupBy('t.transaction_id')
            ->orderBy('t.transaction_date', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // ── Top selling products (today) ───────────────────────────
        $topProducts = $transactionModel->getTopSellingProducts(5, $today, $today);

        // ── Low-stock items list ───────────────────────────────────
        $lowStockItems = $productModel
            ->whereIn('status', ['low_stock', 'out_of_stock'])
            ->orderBy('stock', 'ASC')
            ->findAll(6);

        // ── Category item counts ───────────────────────────────────
        $categoryStats = $db->table('categories c')
            ->select('c.category_name, COUNT(p.product_id) AS item_count')
            ->join('products p', 'p.category_id = c.category_id', 'left')
            ->groupBy('c.category_id, c.category_name')
            ->orderBy('item_count', 'DESC')
            ->get()->getResultArray();

        return view('admin/dashboard', [
            'activeMenu'         => 'dashboard',
            'totalStaff'         => $totalStaff,
            'staffOnDuty'        => $staffOnDuty,
            'totalItems'         => $totalItems,
            'inStockCount'       => $inStockCount,
            'lowStockCount'      => $lowStockCount,
            'outOfStockCount'    => $outOfStockCount,
            'totalCustomers'     => $totalCustomers,
            'damageItemCount'    => $damageItemCount,
            'todaySales'         => $todaySales,
            'todayTxns'          => $todayTxns,
            'todayItemsSold'     => $todayItemsSold,
            'todayProfit'        => $todayProfit,
            'monthlySales'       => $monthlySales,
            'recentTransactions' => $recentTransactions,
            'topProducts'        => $topProducts,
            'lowStockItems'      => $lowStockItems,
            'categoryStats'      => $categoryStats,
        ]);
    }
}
