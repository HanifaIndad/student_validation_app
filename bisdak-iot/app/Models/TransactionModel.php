<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'transaction_ref',
        'user_id',
        'cashier_name',
        'total_amount',
        'payment_amount',
        'change_amount',
        'payment_method',
        'total_items',
        'transaction_date',
        'status',
        'voided_by',
        'voided_at',
        'notes'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'transaction_ref' => 'required|is_unique[transactions.transaction_ref]',
        'user_id' => 'required|integer',
        'total_amount' => 'required|decimal',
        'payment_amount' => 'required|decimal',
        'payment_method' => 'required|in_list[cash,card,gcash,maya,bank_transfer]',
        'status' => 'permit_empty|in_list[completed,voided,pending]',
    ];

    protected $validationMessages = [
        'transaction_ref' => [
            'required' => 'Transaction reference is required',
            'is_unique' => 'Transaction reference already exists'
        ],
        'payment_method' => [
            'in_list' => 'Invalid payment method'
        ]
    ];

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get transactions with items
     */
    public function getTransactionWithItems($transactionId)
    {
        $transaction = $this->find($transactionId);

        if (!$transaction) {
            return null;
        }

        $transactionItemModel = new TransactionItemModel();
        $transaction['items'] = $transactionItemModel
            ->where('transaction_id', $transactionId)
            ->findAll();

        return $transaction;
    }

    /**
     * Get daily sales summary
     */
    public function getDailySales($date = null)
    {
        $date = $date ?? date('Y-m-d');

        return $this->select('
                COUNT(*) as total_transactions,
                SUM(total_amount) as total_sales,
                SUM(total_items) as total_items_sold,
                payment_method
            ')
            ->where('DATE(transaction_date)', $date)
            ->where('status', 'completed')
            ->groupBy('payment_method')
            ->findAll();
    }

    /**
     * Get sales report by date range
     */
    public function getSalesReport($startDate, $endDate)
    {
        return $this->select('
                DATE(transaction_date) as date,
                COUNT(*) as total_transactions,
                SUM(total_amount) as total_sales,
                SUM(total_items) as total_items_sold
            ')
            ->where('DATE(transaction_date) >=', $startDate)
            ->where('DATE(transaction_date) <=', $endDate)
            ->where('status', 'completed')
            ->groupBy('DATE(transaction_date)')
            ->orderBy('date', 'ASC')
            ->findAll();
    }

    /**
     * Get top selling products
     */
    public function getTopSellingProducts($limit = 10, $startDate = null, $endDate = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table . ' t');

        $builder->select('
            ti.product_id,
            ti.product_name,
            p.item_image,
            SUM(ti.quantity) as total_quantity,
            SUM(ti.subtotal) as total_revenue
        ')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('t.status', 'completed');

        if ($startDate && $endDate) {
            $builder->where('DATE(t.transaction_date) >=', $startDate)
                ->where('DATE(t.transaction_date) <=', $endDate);
        }

        return $builder->groupBy('ti.product_id, ti.product_name')
            ->orderBy('total_quantity', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get top selling products with total revenue and profit.
     */
    public function getTopSellingProductsWithProfit($limit = 10, $startDate = null, $endDate = null): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table . ' t');

        $builder->select('ti.product_id,
            ti.product_name,
            p.item_image,
            SUM(ti.quantity) as total_quantity,
            SUM(ti.subtotal) as total_revenue,
            SUM((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity) as total_profit')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('t.status', 'completed');

        if ($startDate && $endDate) {
            $builder->where('DATE(t.transaction_date) >=', $startDate)
                ->where('DATE(t.transaction_date) <=', $endDate);
        }

        return $builder->groupBy('ti.product_id, ti.product_name')
            ->orderBy('total_quantity', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get cashier performance
     */
    public function getCashierPerformance($startDate = null, $endDate = null)
    {
        $query = $this->select('
                user_id,
                cashier_name,
                COUNT(*) as total_transactions,
                SUM(total_amount) as total_sales
            ')
            ->where('status', 'completed');

        if ($startDate && $endDate) {
            $query->where('DATE(transaction_date) >=', $startDate)
                ->where('DATE(transaction_date) <=', $endDate);
        }

        return $query->groupBy('user_id, cashier_name')
            ->orderBy('total_sales', 'DESC')
            ->findAll();
    }

    /**
     * Get completed transactions for detailed sales reporting.
     */
    public function getDetailedSalesTransactions($startDate, $endDate, $limit = 200)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table . ' t');

        return $builder->select('t.transaction_id,
                t.transaction_ref,
                t.total_amount,
                t.payment_method,
                t.transaction_date,
                t.notes,
                COALESCE(SUM((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity), 0) AS total_profit')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'left')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('DATE(t.transaction_date) >=', $startDate)
            ->where('DATE(t.transaction_date) <=', $endDate)
            ->where('t.status', 'completed')
            ->groupBy('t.transaction_id, t.transaction_ref, t.total_amount, t.payment_method, t.transaction_date, t.notes')
            ->orderBy('t.transaction_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get total business profit by date range using completed transactions only.
     */
    public function getTotalProfit($startDate, $endDate): float
    {
        $db = \Config\Database::connect();
        $row = $db->table($this->table . ' t')
            ->select('COALESCE(SUM((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity), 0) AS total_profit')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'inner')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('DATE(t.transaction_date) >=', $startDate)
            ->where('DATE(t.transaction_date) <=', $endDate)
            ->where('t.status', 'completed')
            ->get()
            ->getRowArray();

        return (float) ($row['total_profit'] ?? 0);
    }

    /**
     * Get daily profit totals grouped by transaction date.
     */
    public function getProfitByDateRange($startDate, $endDate): array
    {
        $db = \Config\Database::connect();

        return $db->table($this->table . ' t')
            ->select('DATE(t.transaction_date) AS date,
                COALESCE(SUM((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity), 0) AS total_profit')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'inner')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('DATE(t.transaction_date) >=', $startDate)
            ->where('DATE(t.transaction_date) <=', $endDate)
            ->where('t.status', 'completed')
            ->groupBy('DATE(t.transaction_date)')
            ->orderBy('DATE(t.transaction_date)', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get all sold line items for a specific date from completed transactions.
     */
    public function getDailySoldItems($date, $limit = 2000): array
    {
        $db = \Config\Database::connect();

        return $db->table($this->table . ' t')
            ->select('ti.item_id,
                ti.transaction_id,
                ti.product_id,
                ti.product_name,
                ti.quantity,
                ti.unit_price,
                ti.subtotal,
                ti.serial_numbers,
                t.transaction_ref,
                t.transaction_date,
                t.payment_method,
                t.notes,
                COALESCE(p.cost, 0) AS cost_price,
                ((ti.unit_price - COALESCE(p.cost, 0)) * ti.quantity) AS line_profit')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'inner')
            ->join('products p', 'p.product_id = ti.product_id', 'left')
            ->where('DATE(t.transaction_date)', $date)
            ->where('t.status', 'completed')
            ->orderBy('t.transaction_date', 'DESC')
            ->orderBy('ti.item_id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get sold products summary by date range from completed transactions.
     */
    public function getSoldItemsSummary($startDate, $endDate, $limit = 100): array
    {
        $db = \Config\Database::connect();

        return $db->table($this->table . ' t')
            ->select('ti.product_id,
                ti.product_name,
                SUM(ti.quantity) AS total_quantity,
                SUM(ti.subtotal) AS total_sales')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'inner')
            ->where('DATE(t.transaction_date) >=', $startDate)
            ->where('DATE(t.transaction_date) <=', $endDate)
            ->where('t.status', 'completed')
            ->groupBy('ti.product_id, ti.product_name')
            ->orderBy('total_quantity', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Get sold item entries (with day/time) by date range.
     */
    public function getSoldItemsDetailed($startDate, $endDate, $limit = 300): array
    {
        $db = \Config\Database::connect();

        return $db->table($this->table . ' t')
            ->select('t.transaction_id,
                t.transaction_date,
                t.transaction_ref,
                t.notes,
                ti.item_id,
                ti.product_id,
                ti.product_name,
                ti.quantity,
                ti.subtotal,
                ti.serial_numbers')
            ->join('transaction_items ti', 'ti.transaction_id = t.transaction_id', 'inner')
            ->where('DATE(t.transaction_date) >=', $startDate)
            ->where('DATE(t.transaction_date) <=', $endDate)
            ->where('t.status', 'completed')
            ->orderBy('t.transaction_date', 'DESC')
            ->orderBy('ti.item_id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
