<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\ReservationModel;

class CashierController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/login');
        }

        $db     = \Config\Database::connect();
        $today  = date('Y-m-d');
        $userId = session()->get('user_id');

        // ── Today's completed transactions for this cashier ───────────────
        $txToday = $db->table('transactions')
            ->where('user_id', $userId)
            ->where('DATE(transaction_date)', $today)
            ->where('status', 'completed')
            ->get()->getResultArray();

        $salesToday        = array_sum(array_column($txToday, 'total_amount'));
        $transactionsToday = count($txToday);

        // ── Items sold today ───────────────────────────────────────────────
        $itemsSoldRow = $db->query("
            SELECT COALESCE(SUM(ti.quantity), 0) AS total_qty
            FROM   transaction_items ti
            JOIN   transactions t ON t.transaction_id = ti.transaction_id
            WHERE  t.user_id               = ?
              AND  DATE(t.transaction_date) = ?
              AND  t.status                = 'completed'
        ", [$userId, $today])->getRowArray();

        $itemsSoldToday = (int)($itemsSoldRow['total_qty'] ?? 0);

        // ── Average transaction value today ───────────────────────────────
        $avgTransaction = $transactionsToday > 0
            ? round($salesToday / $transactionsToday, 2)
            : 0;

        // ── Today's profit for this cashier (completed sales only) ───────
        $profitRow = $db->query("\n            SELECT COALESCE(SUM((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity), 0) AS total_profit\n            FROM transaction_items ti\n            JOIN transactions t ON t.transaction_id = ti.transaction_id\n            LEFT JOIN products p ON p.product_id = ti.product_id\n            WHERE t.user_id = ?\n              AND DATE(t.transaction_date) = ?\n              AND t.status = 'completed'\n        ", [$userId, $today])->getRowArray();

        $todayProfit = (float) ($profitRow['total_profit'] ?? 0);


        // ── Low stock count (store-wide) ──────────────────────────────────
        $lowStockCount = $db->table('products')
            ->where('stock > 0 AND stock <= low_stock_alert', null, false)
            ->countAllResults();

        // ── Out of stock count (store-wide) ───────────────────────────────
        $outOfStockCount = $db->table('products')
            ->where('stock <=', 0)
            ->countAllResults();

        // ── Pending reservations (store-wide) ────────────────────────────
        $reservationModel = new ReservationModel();
        $reservationModel->autoCancelOverduePending();
        $pendingReservationCount = $reservationModel
            ->where('status', 'pending')
            ->countAllResults();

        // ── Recent transactions today — newest first, limit 20 ────────────
        $recentTransactions = $db->table('transactions t')
            ->select('t.*, 
                 COALESCE(SUM(ti.quantity), 0) - COALESCE(SUM(CASE WHEN ri.condition = "damaged" THEN ri.quantity ELSE 0 END), 0) AS total_items')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'LEFT')
            ->join('return_items ri', 'ri.transaction_item_id = ti.item_id', 'LEFT')
            ->where('t.user_id', $userId)
            ->where('DATE(t.transaction_date)', $today)
            ->groupBy('t.transaction_id')
            ->orderBy('t.transaction_date', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return view('cashier/dashboard', [
            'activeMenu'         => 'dashboard',
            'salesToday'         => $salesToday,
            'todayProfit'        => $todayProfit,
            'transactionsToday'  => $transactionsToday,
            'itemsSoldToday'     => $itemsSoldToday,
            'avgTransaction'     => $avgTransaction,
            'lowStockCount'      => $lowStockCount,
            'outOfStockCount'    => $outOfStockCount,
            'pendingReservationCount' => $pendingReservationCount,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}