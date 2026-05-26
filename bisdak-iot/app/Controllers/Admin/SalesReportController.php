<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\TransactionModel;

class SalesReportController extends BaseController
{
    public function salesReport()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/unauthorized');
        }

        $transactionModel = new TransactionModel();

        // ── Daily (today) ────────────────────────────────────────────────
        $today      = date('Y-m-d');
        $dailyRows  = $transactionModel->getDailySales($today);
        $dailyTotal = array_sum(array_column($dailyRows, 'total_sales'));
        $dailyTxns  = array_sum(array_column($dailyRows, 'total_transactions'));
        $dailyItems = array_sum(array_column($dailyRows, 'total_items_sold'));
        $dailyTax = round($dailyTotal * 0.12 / 1.12, 2);
        $dailyProfit = $transactionModel->getTotalProfit($today, $today);

        // ── Weekly (Mon–Sun of current week) ─────────────────────────────
        $weekStart  = date('Y-m-d', strtotime('monday this week'));
        $weekEnd    = date('Y-m-d', strtotime('sunday this week'));
        $weeklySalesRows = $transactionModel->getSalesReport($weekStart, $weekEnd);
        $weeklyProfitRows = $transactionModel->getProfitByDateRange($weekStart, $weekEnd);

        $weeklySalesMap = [];
        foreach ($weeklySalesRows as $row) {
            $weeklySalesMap[$row['date']] = $row;
        }

        $weeklyProfitMap = [];
        foreach ($weeklyProfitRows as $row) {
            $weeklyProfitMap[$row['date']] = (float) ($row['total_profit'] ?? 0);
        }

        $weeklyRows = [];
        $cursor = strtotime($weekStart);
        $weekEndTs = strtotime($weekEnd);

        while ($cursor <= $weekEndTs) {
            $dateKey = date('Y-m-d', $cursor);
            $salesRow = $weeklySalesMap[$dateKey] ?? [
                'date' => $dateKey,
                'total_transactions' => 0,
                'total_sales' => 0,
                'total_items_sold' => 0,
            ];

            $weeklyRows[] = [
                'date' => $dateKey,
                'total_transactions' => (int) ($salesRow['total_transactions'] ?? 0),
                'total_sales' => (float) ($salesRow['total_sales'] ?? 0),
                'total_items_sold' => (int) ($salesRow['total_items_sold'] ?? 0),
                'total_profit' => (float) ($weeklyProfitMap[$dateKey] ?? 0),
            ];

            $cursor = strtotime('+1 day', $cursor);
        }

        $weeklyTotal = array_sum(array_column($weeklyRows, 'total_sales'));
        $weeklyTxns  = array_sum(array_column($weeklyRows, 'total_transactions'));
        $weeklyItems = array_sum(array_column($weeklyRows, 'total_items_sold'));
        $weeklyTax = round($weeklyTotal * 0.12 / 1.12, 2);
        $weeklyProfit = array_sum(array_column($weeklyRows, 'total_profit'));

        $weeklyBestDay = null;
        foreach ($weeklyRows as $row) {
            if ($weeklyBestDay === null || (float) $row['total_sales'] > (float) $weeklyBestDay['total_sales']) {
                $weeklyBestDay = $row;
            }
        }

        $weeklyTopProducts = $transactionModel->getTopSellingProducts(5, $weekStart, $weekEnd);
        $weeklyBestProduct = $weeklyTopProducts[0] ?? null;

        // ── Monthly (current month) ───────────────────────────────────────
        $monthStart   = date('Y-m-01');
        $monthEnd     = date('Y-m-t');
        $monthlySalesRows = $transactionModel->getSalesReport($monthStart, $monthEnd);
        $monthlyProfitRows = $transactionModel->getProfitByDateRange($monthStart, $monthEnd);

        $monthlySalesMap = [];
        foreach ($monthlySalesRows as $row) {
            $monthlySalesMap[$row['date']] = $row;
        }

        $monthlyProfitMap = [];
        foreach ($monthlyProfitRows as $row) {
            $monthlyProfitMap[$row['date']] = (float) ($row['total_profit'] ?? 0);
        }

        $monthlyRows = [];
        $monthCursor = strtotime($monthStart);
        $monthEndTs = strtotime($monthEnd);

        while ($monthCursor <= $monthEndTs) {
            $dateKey = date('Y-m-d', $monthCursor);
            $salesRow = $monthlySalesMap[$dateKey] ?? [
                'date' => $dateKey,
                'total_transactions' => 0,
                'total_sales' => 0,
                'total_items_sold' => 0,
            ];

            $monthlyRows[] = [
                'date' => $dateKey,
                'total_transactions' => (int) ($salesRow['total_transactions'] ?? 0),
                'total_sales' => (float) ($salesRow['total_sales'] ?? 0),
                'total_items_sold' => (int) ($salesRow['total_items_sold'] ?? 0),
                'total_profit' => (float) ($monthlyProfitMap[$dateKey] ?? 0),
            ];

            $monthCursor = strtotime('+1 day', $monthCursor);
        }

        $monthlyTotal = array_sum(array_column($monthlyRows, 'total_sales'));
        $monthlyTxns  = array_sum(array_column($monthlyRows, 'total_transactions'));
        $monthlyItems = array_sum(array_column($monthlyRows, 'total_items_sold'));
        $monthlyTax = round($monthlyTotal * 0.12 / 1.12, 2);
        $monthlyProfit = array_sum(array_column($monthlyRows, 'total_profit'));

        $monthlyWeekRows = [];
        foreach ($monthlyRows as $row) {
            $day = (int) date('j', strtotime($row['date']));
            $weekNumber = (int) ceil($day / 7);

            if (!isset($monthlyWeekRows[$weekNumber])) {
                $monthlyWeekRows[$weekNumber] = [
                    'week_number' => $weekNumber,
                    'label' => 'Week ' . $weekNumber,
                    'total_sales' => 0.0,
                    'total_items_sold' => 0,
                    'total_profit' => 0.0,
                ];
            }

            $monthlyWeekRows[$weekNumber]['total_sales'] += (float) ($row['total_sales'] ?? 0);
            $monthlyWeekRows[$weekNumber]['total_items_sold'] += (int) ($row['total_items_sold'] ?? 0);
            $monthlyWeekRows[$weekNumber]['total_profit'] += (float) ($row['total_profit'] ?? 0);
        }

        $monthlyWeekRows = array_values($monthlyWeekRows);

        $monthlyBestWeek = null;
        foreach ($monthlyWeekRows as $row) {
            if ($monthlyBestWeek === null || (float) $row['total_sales'] > (float) $monthlyBestWeek['total_sales']) {
                $monthlyBestWeek = $row;
            }
        }

        // ── Top Products (month) ──────────────────────────────────────────
        $monthlyTopProducts = $transactionModel->getTopSellingProductsWithProfit(10, $monthStart, $monthEnd);
        $monthlyBestProduct = $monthlyTopProducts[0] ?? null;

        // ── Cashier Performance (month) ───────────────────────────────────
        $cashierPerformance = $transactionModel->getCashierPerformance($monthStart, $monthEnd);

        // ── Detailed Transactions (daily/weekly/monthly) ───────────────────
        $dailyReportTransactions = $this->enrichDetailedTransactions(
            $transactionModel->getDetailedSalesTransactions($today, $today, 300)
        );
        $weeklyReportTransactions = $this->enrichDetailedTransactions(
            $transactionModel->getDetailedSalesTransactions($weekStart, $weekEnd, 500)
        );
        $reportTransactions = $this->enrichDetailedTransactions(
            $transactionModel->getDetailedSalesTransactions($monthStart, $monthEnd, 1000)
        );
        $dailySoldItems = $transactionModel->getDailySoldItems($today, 3000);

        $dailyTransactionMap = [];
        foreach ($dailyReportTransactions as $transaction) {
            $dailyTransactionMap[(int) $transaction['transaction_id']] = $transaction;
        }

        foreach ($dailySoldItems as &$soldItem) {
            $transactionId = (int) ($soldItem['transaction_id'] ?? 0);
            $transaction = $dailyTransactionMap[$transactionId] ?? null;

            if ($transaction) {
                $soldItem['sale_source'] = $transaction['sale_source'] ?? 'Walk-in';
                $soldItem['customer_display'] = $transaction['customer_display'] ?? 'Walk-in Customer';
            } else {
                $meta = $this->parseTransactionNotes((string) ($soldItem['notes'] ?? ''));
                $isReservationSale = $meta['source'] === 'reservation' || !empty($meta['reservation_ref']);
                $soldItem['sale_source'] = $isReservationSale ? 'Reservation' : 'Walk-in';
                $soldItem['customer_display'] = $meta['customer_name'] ?: 'Walk-in Customer';
            }
        }
        unset($soldItem);

        return view('admin/reports/sales', [
            'activeMenu'         => 'sales_report',
            // daily
            'dailyRows'          => $dailyRows,
            'dailyTotal'         => $dailyTotal,
            'dailyTax'           => $dailyTax,
            'dailyTxns'          => $dailyTxns,
            'dailyItems'         => $dailyItems,
            'dailyProfit'        => $dailyProfit,
            'today'              => $today,
            // weekly
            'weeklyRows'         => $weeklyRows,
            'weeklyTotal'        => $weeklyTotal,
            'weeklyTax'          => $weeklyTax,
            'weeklyTxns'         => $weeklyTxns,
            'weeklyItems'        => $weeklyItems,
            'weeklyProfit'       => $weeklyProfit,
            'weekStart'          => $weekStart,
            'weekEnd'            => $weekEnd,
            'weeklyBestDay'      => $weeklyBestDay,
            'weeklyTopProducts'  => $weeklyTopProducts,
            'weeklyBestProduct'  => $weeklyBestProduct,
            // monthly
            'monthlyRows'        => $monthlyRows,
            'monthlyTotal'       => $monthlyTotal,
            'monthlyTax'         => $monthlyTax,
            'monthlyTxns'        => $monthlyTxns,
            'monthlyItems'       => $monthlyItems,
            'monthlyProfit'      => $monthlyProfit,
            'monthlyWeekRows'    => $monthlyWeekRows,
            'monthlyBestWeek'    => $monthlyBestWeek,
            'monthlyTopProducts' => $monthlyTopProducts,
            'monthlyBestProduct' => $monthlyBestProduct,
            'monthLabel'         => date('F Y'),
            // extras
            'cashierPerformance' => $cashierPerformance,
            'dailyReportTransactions'  => $dailyReportTransactions,
            'dailySoldItems'     => $dailySoldItems,
            'weeklyReportTransactions' => $weeklyReportTransactions,
            'reportTransactions' => $reportTransactions,
        ]);
    }

    /**
     * AJAX: real-time profit summary for daily, weekly, monthly ranges.
     */
    public function profitSummary()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized',
            ])->setStatusCode(401);
        }

        $transactionModel = new TransactionModel();
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        return $this->response->setJSON([
            'status' => 'success',
            'profits' => [
                'daily' => $transactionModel->getTotalProfit($today, $today),
                'weekly' => $transactionModel->getTotalProfit($weekStart, $weekEnd),
                'monthly' => $transactionModel->getTotalProfit($monthStart, $monthEnd),
            ],
        ]);
    }

    /**
     * Resolve transaction source and customer display across raw detailed rows.
     */
    private function enrichDetailedTransactions(array $transactions): array
    {
        $reservationRefs    = [];

        foreach ($transactions as $txn) {
            $meta = $this->parseTransactionNotes((string) ($txn['notes'] ?? ''));
            if (!empty($meta['reservation_ref'])) {
                $reservationRefs[] = $meta['reservation_ref'];
            }
        }

        $reservationMap = [];
        $reservationRefs = array_values(array_unique($reservationRefs));

        if (!empty($reservationRefs)) {
            $reservationRows = (new ReservationModel())
                ->select('reservation_id, reservation_ref, customer_name')
                ->whereIn('reservation_ref', $reservationRefs)
                ->findAll();

            foreach ($reservationRows as $reservation) {
                $reservationMap[$reservation['reservation_ref']] = $reservation;
            }
        }

        foreach ($transactions as &$txn) {
            $meta = $this->parseTransactionNotes((string) ($txn['notes'] ?? ''));
            $isReservationSale = $meta['source'] === 'reservation' || !empty($meta['reservation_ref']);
            $reservation = !empty($meta['reservation_ref'])
                ? ($reservationMap[$meta['reservation_ref']] ?? null)
                : null;

            $txn['sale_source'] = $isReservationSale ? 'Reservation' : 'Walk-in';
            $txn['reservation_ref'] = $meta['reservation_ref'] ?: null;
            $txn['reservation_id'] = $reservation['reservation_id'] ?? null;

            if ($isReservationSale) {
                $txn['customer_display'] = $reservation['customer_name']
                    ?? ($meta['customer_name'] ?: 'Reserved Customer');
            } else {
                $txn['customer_display'] = $meta['customer_name'] ?: 'Walk-in Customer';
            }
        }
        unset($txn);

        return $transactions;
    }

    /**
     * Parse structured notes created at POS checkout.
     */
    private function parseTransactionNotes(string $notes): array
    {
        $result = [
            'customer_name'   => '',
            'source'          => 'walk_in',
            'reservation_ref' => '',
        ];

        if ($notes === '') {
            return $result;
        }

        $parts = array_map('trim', explode('|', $notes));

        foreach ($parts as $part) {
            if (stripos($part, 'Customer:') === 0) {
                $result['customer_name'] = trim(substr($part, strlen('Customer:')));
                continue;
            }

            if (stripos($part, 'Source:') === 0) {
                $source = strtolower(trim(substr($part, strlen('Source:'))));
                $result['source'] = $source === 'reservation' ? 'reservation' : 'walk_in';
                continue;
            }

            if (stripos($part, 'Reservation Ref:') === 0) {
                $result['reservation_ref'] = trim(substr($part, strlen('Reservation Ref:')));
            }
        }

        if ($result['reservation_ref'] !== '' && $result['source'] !== 'reservation') {
            $result['source'] = 'reservation';
        }

        return $result;
    }
}
