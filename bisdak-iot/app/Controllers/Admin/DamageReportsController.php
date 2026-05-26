<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use CodeIgniter\Database\BaseBuilder;

class DamageReportsController extends BaseController
{
    public function damageReports()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/unauthorized');
        }

        $damageReports = $this->buildDamageReportsQuery()->get()->getResultArray();

        $totalQtyDamaged = array_sum(array_map(static fn(array $report): int => (int) ($report['qty_damaged'] ?? 0), $damageReports));

        return view('admin/reports/damage', [
            'activeMenu'      => 'damage_reports',
            'damageReports'   => $damageReports,
            'totalReports'    => count($damageReports),
            'totalQtyDamaged' => $totalQtyDamaged,
        ]);
    }

    public function exportDamageReports()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/unauthorized');
        }

        $damageReports = $this->buildDamageReportsQuery()->get()->getResultArray();

        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, [
            'Return Ref',
            'Date Returned',
            'Product',
            'Category',
            'Barcode',
            'Quantity',
            'Processed By',
            'Notes',
            'Resolution',
        ]);

        foreach ($damageReports as $report) {
            fputcsv($handle, [
                $report['return_ref'] ?? '',
                $report['reported_at'] ?? '',
                $report['product_name'] ?? '',
                $report['category_name'] ?? '',
                $report['barcode'] ?? '',
                (int) ($report['qty_damaged'] ?? 0),
                $report['reported_by_name'] ?? '',
                $report['reason'] ?? '',
                ucfirst((string) ($report['status'] ?? 'disposed')),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        $fileName = 'damage-reports-' . date('Y-m-d-His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody($csv);
    }

    private function buildDamageReportsQuery(): BaseBuilder
    {
        $transactionModel = new TransactionModel();
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $from = trim((string) ($this->request->getGet('from') ?? ''));
        $to = trim((string) ($this->request->getGet('to') ?? ''));

        $builder = $transactionModel->builder()
            ->select([
                'return_items.id AS damage_id',
                'returns.return_ref',
                'transactions.transaction_ref',
                'returns.created_at AS reported_at',
                'products.item_name AS product_name',
                'return_items.quantity AS qty_damaged',
                'returns.notes AS reason',
                'return_items.resolution AS status',
                'products.item_image',
                'products.barcode',
                'categories.category_name',
                'COALESCE(NULLIF(TRIM(CONCAT(sd.first_name, " ", sd.last_name)), ""), NULLIF(TRIM(CONCAT(ad.first_name, " ", ad.last_name)), ""), NULLIF(TRIM(CONCAT(cd.first_name, " ", cd.last_name)), ""), NULLIF(u.username, ""), "Unknown") AS reported_by_name',
            ])
            ->join('returns', 'returns.transaction_id = transactions.transaction_id', 'inner')
            ->join('return_items', 'return_items.return_id = returns.return_id', 'inner')
            ->join('products', 'products.product_id = return_items.product_id', 'left')
            ->join('categories', 'categories.category_id = products.category_id', 'left')
            ->join('users u', 'u.id = returns.user_id', 'left')
            ->join('staff_details sd', 'sd.user_id = u.id', 'left')
            ->join('admin_details ad', 'ad.user_id = u.id', 'left')
            ->join('customer_details cd', 'cd.user_id = u.id', 'left')
            ->where('returns.type', 'damaged');

        if ($from !== '') {
            $builder->where('DATE(returns.created_at) >=', $from);
        }

        if ($to !== '') {
            $builder->where('DATE(returns.created_at) <=', $to);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('products.item_name', $search)
                ->orLike('returns.notes', $search)
                ->orLike('transactions.transaction_ref', $search)
                ->orLike('returns.return_ref', $search)
                ->orLike('u.username', $search)
                ->orLike('sd.first_name', $search)
                ->orLike('sd.last_name', $search)
                ->orLike('ad.first_name', $search)
                ->orLike('ad.last_name', $search)
                ->groupEnd();
        }

        return $builder->orderBy('returns.created_at', 'DESC');
    }
}
