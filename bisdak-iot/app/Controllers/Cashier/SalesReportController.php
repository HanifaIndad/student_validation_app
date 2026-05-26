<?php

namespace App\Controllers\Cashier;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class SalesReportController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'cashier') {
            return redirect()->to('/unauthorized');
        }

        $transactionModel = new TransactionModel();

        $today = date('Y-m-d');
        $dailyRows = $transactionModel->getDailySales($today);
        $dailySoldItems = $transactionModel->getSoldItemsDetailed($today, $today, 300);
        $dailySoldItems = $this->enrichSoldItems($dailySoldItems);
        $dailyTotal = array_sum(array_column($dailyRows, 'total_sales'));
        $dailyTxns = array_sum(array_column($dailyRows, 'total_transactions'));
        $dailyItems = array_sum(array_column($dailyRows, 'total_items_sold'));
        $dailyTax = round($dailyTotal * 0.12 / 1.12, 2);
        $dailyProfit = $transactionModel->getTotalProfit($today, $today);

        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $weeklyRows = $transactionModel->getSalesReport($weekStart, $weekEnd);
        $weeklySoldItems = $transactionModel->getSoldItemsDetailed($weekStart, $weekEnd, 500);
        $weeklySoldItems = $this->enrichSoldItems($weeklySoldItems);
        $weeklyTotal = array_sum(array_column($weeklyRows, 'total_sales'));
        $weeklyTxns = array_sum(array_column($weeklyRows, 'total_transactions'));
        $weeklyItems = array_sum(array_column($weeklyRows, 'total_items_sold'));
        $weeklyChartLabels = array_map(static fn (array $row): string => date('M d', strtotime((string) ($row['date'] ?? 'now'))), $weeklyRows);
        $weeklyChartData = array_map(static fn (array $row): float => (float) ($row['total_sales'] ?? 0), $weeklyRows);
        $weeklyTransactionChartData = array_map(static fn (array $row): int => (int) ($row['total_transactions'] ?? 0), $weeklyRows);
        $weeklyTax = round($weeklyTotal * 0.12 / 1.12, 2);
        $weeklyProfit = $transactionModel->getTotalProfit($weekStart, $weekEnd);
        $weeklyAverageDailySales = round($weeklyTotal / 7, 2);

        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $monthlyRows = $transactionModel->getSalesReport($monthStart, $monthEnd);
        $monthlySoldItems = $transactionModel->getSoldItemsDetailed($monthStart, $monthEnd, 1000);
        $monthlyTopProducts = $transactionModel->getTopSellingProducts(1, $monthStart, $monthEnd);
        $monthlySoldItems = $this->enrichSoldItems($monthlySoldItems);
        $monthlyTotal = array_sum(array_column($monthlyRows, 'total_sales'));
        $monthlyTxns = array_sum(array_column($monthlyRows, 'total_transactions'));
        $monthlyItems = array_sum(array_column($monthlyRows, 'total_items_sold'));
        $monthlyChartLabels = array_map(static fn (array $row): string => date('M d', strtotime((string) ($row['date'] ?? 'now'))), $monthlyRows);
        $monthlyChartData = array_map(static fn (array $row): float => (float) ($row['total_sales'] ?? 0), $monthlyRows);
        $monthlyTax = round($monthlyTotal * 0.12 / 1.12, 2);
        $monthlyProfit = $transactionModel->getTotalProfit($monthStart, $monthEnd);
        $monthlyBestSeller = $monthlyTopProducts[0] ?? null;

        return view('cashier/reports/sales', [
            'activeMenu' => 'sales_report',
            'today' => $today,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'monthLabel' => date('F Y'),
            'dailyRows' => $dailyRows,
            'dailySoldItems' => $dailySoldItems,
            'dailyTotal' => $dailyTotal,
            'dailyTax' => $dailyTax,
            'dailyProfit' => $dailyProfit,
            'dailyTxns' => $dailyTxns,
            'dailyItems' => $dailyItems,
            'weeklyRows' => $weeklyRows,
            'weeklySoldItems' => $weeklySoldItems,
            'weeklyTotal' => $weeklyTotal,
            'weeklyTax' => $weeklyTax,
            'weeklyProfit' => $weeklyProfit,
            'weeklyAverageDailySales' => $weeklyAverageDailySales,
            'weeklyChartLabels' => $weeklyChartLabels,
            'weeklyChartData' => $weeklyChartData,
            'weeklyTransactionChartData' => $weeklyTransactionChartData,
            'weeklyTxns' => $weeklyTxns,
            'weeklyItems' => $weeklyItems,
            'monthlyRows' => $monthlyRows,
            'monthlySoldItems' => $monthlySoldItems,
            'monthlyTotal' => $monthlyTotal,
            'monthlyTax' => $monthlyTax,
            'monthlyProfit' => $monthlyProfit,
            'monthlyChartLabels' => $monthlyChartLabels,
            'monthlyChartData' => $monthlyChartData,
            'monthlyBestSeller' => $monthlyBestSeller,
            'monthlyTxns' => $monthlyTxns,
            'monthlyItems' => $monthlyItems,
        ]);
    }

    private function enrichSoldItems(array $items): array
    {
        if (empty($items)) {
            return $items;
        }

        $fallbackSerialsByRow = $this->buildFallbackSerialsByRow($items);

        foreach ($items as &$item) {
            $meta = $this->parseTransactionNotes((string) ($item['notes'] ?? ''));
            $isReservationSale = $meta['source'] === 'reservation' || !empty($meta['reservation_ref']);
            $serials = $this->extractSerialNumbers($item['serial_numbers'] ?? '');

            if (empty($serials)) {
                $itemKey = $this->buildItemKey($item);
                if ($itemKey !== '' && !empty($fallbackSerialsByRow[$itemKey])) {
                    $serials = $fallbackSerialsByRow[$itemKey];
                }
            }

            $item['sale_source'] = $isReservationSale ? 'Reservation' : 'Walk-in';
            $item['customer_display'] = $isReservationSale
                ? ($meta['customer_name'] !== '' ? $meta['customer_name'] : 'Reserved Customer')
                : 'Walk-in Customer';
            $item['serial_list'] = $serials;
            $item['serial_display'] = !empty($serials) ? implode(', ', $serials) : '—';
        }
        unset($item);

        return $items;
    }

    private function buildFallbackSerialsByRow(array $items): array
    {
        $transactionIds = array_values(array_unique(array_filter(array_map(
            static fn(array $item): int => (int) ($item['transaction_id'] ?? 0),
            $items
        ), static fn(int $id): bool => $id > 0)));

        if (empty($transactionIds)) {
            return [];
        }

        try {
            $db = \Config\Database::connect();
            $rows = $db->table('product_items')
                ->select('transaction_id, product_id, serial_number, product_item_id')
                ->whereIn('transaction_id', $transactionIds)
                ->where('status', 'sold')
                ->where('serial_number IS NOT NULL', null, false)
                ->where('serial_number <>', '')
                ->orderBy('transaction_id', 'ASC')
                ->orderBy('product_id', 'ASC')
                ->orderBy('product_item_id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }

        if (empty($rows)) {
            return [];
        }

        $serialPoolByTransactionProduct = [];
        foreach ($rows as $row) {
            $transactionId = (int) ($row['transaction_id'] ?? 0);
            $productId = (int) ($row['product_id'] ?? 0);
            $serial = trim((string) ($row['serial_number'] ?? ''));
            if ($transactionId <= 0 || $productId <= 0 || $serial === '') {
                continue;
            }

            $poolKey = $this->buildTransactionProductKey($transactionId, $productId);
            $serialPoolByTransactionProduct[$poolKey][] = $serial;
        }

        if (empty($serialPoolByTransactionProduct)) {
            return [];
        }

        $consumedByPoolKey = [];
        $fallbackSerialsByRow = [];

        foreach ($items as $item) {
            $transactionId = (int) ($item['transaction_id'] ?? 0);
            $productId = (int) ($item['product_id'] ?? 0);
            if ($transactionId <= 0 || $productId <= 0) {
                continue;
            }

            $poolKey = $this->buildTransactionProductKey($transactionId, $productId);
            if (empty($serialPoolByTransactionProduct[$poolKey])) {
                continue;
            }

            $quantity = max(1, (int) ($item['quantity'] ?? 0));
            $offset = $consumedByPoolKey[$poolKey] ?? 0;
            $slice = array_slice($serialPoolByTransactionProduct[$poolKey], $offset, $quantity);

            if (empty($slice)) {
                continue;
            }

            $rowKey = $this->buildItemKey($item);
            if ($rowKey === '') {
                continue;
            }

            $fallbackSerialsByRow[$rowKey] = $slice;
            $consumedByPoolKey[$poolKey] = $offset + count($slice);
        }

        return $fallbackSerialsByRow;
    }

    private function extractSerialNumbers($rawSerialNumbers): array
    {
        if (is_array($rawSerialNumbers)) {
            return $this->sanitizeSerialList($rawSerialNumbers);
        }

        $raw = trim((string) $rawSerialNumbers);
        if ($raw === '' || strtolower($raw) === 'null') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (is_array($decoded)) {
                return $this->sanitizeSerialList($decoded);
            }

            if (is_string($decoded)) {
                return $this->sanitizeSerialList([$decoded]);
            }
        }

        $parts = preg_split('/\s*[,;\n|]+\s*/', $raw) ?: [];
        if (empty($parts)) {
            $parts = [$raw];
        }

        return $this->sanitizeSerialList($parts);
    }

    private function sanitizeSerialList(array $serials): array
    {
        $clean = [];

        foreach ($serials as $serial) {
            if (is_array($serial)) {
                foreach ($serial as $nestedSerial) {
                    $value = trim((string) $nestedSerial);
                    if ($value !== '' && strtolower($value) !== 'null') {
                        $clean[] = $value;
                    }
                }
                continue;
            }

            $value = trim((string) $serial);
            if ($value !== '' && strtolower($value) !== 'null') {
                $clean[] = $value;
            }
        }

        return array_values(array_unique($clean));
    }

    private function buildTransactionProductKey(int $transactionId, int $productId): string
    {
        return $transactionId . ':' . $productId;
    }

    private function buildItemKey(array $item): string
    {
        $itemId = (int) ($item['item_id'] ?? 0);
        if ($itemId > 0) {
            return 'item:' . $itemId;
        }

        $transactionId = (int) ($item['transaction_id'] ?? 0);
        $productId = (int) ($item['product_id'] ?? 0);
        $transactionDate = (string) ($item['transaction_date'] ?? '');

        if ($transactionId <= 0 || $productId <= 0 || $transactionDate === '') {
            return '';
        }

        return $transactionId . ':' . $productId . ':' . $transactionDate;
    }

    private function parseTransactionNotes(string $notes): array
    {
        $result = [
            'customer_name' => '',
            'source' => 'walk_in',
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
                if ($source !== '') {
                    $result['source'] = $source;
                }
                continue;
            }

            if (stripos($part, 'Reservation Ref:') === 0) {
                $result['reservation_ref'] = trim(substr($part, strlen('Reservation Ref:')));
            }
        }

        return $result;
    }
}
