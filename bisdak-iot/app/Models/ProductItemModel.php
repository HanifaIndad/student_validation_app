<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductItemModel extends Model
{
    protected $table            = 'product_items';
    protected $primaryKey       = 'product_item_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'product_id',
        'serial_number',
        'status',
        'reservation_id',
        'transaction_id',
        'reserved_until',
        'sold_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getInStockCount(int $productId): int
    {
        return $this->where('product_id', $productId)
            ->where('status', 'in_stock')
            ->countAllResults();
    }

    public function countReservedByReservation(int $reservationId, int $productId): int
    {
        return $this->where('reservation_id', $reservationId)
            ->where('product_id', $productId)
            ->where('status', 'reserved')
            ->countAllResults();
    }

    public function createInStockItems(int $productId, string $productCode, int $quantity): array
    {
        return $this->createItems($productId, $productCode, $quantity, 'in_stock', null, null);
    }

    public function reserveFromStock(int $productId, int $quantity, int $reservationId, ?string $reservedUntil): array
    {
        if ($quantity <= 0) {
            return [];
        }

        $candidates = $this->where('product_id', $productId)
            ->where('status', 'in_stock')
            ->orderBy('product_item_id', 'ASC')
            ->findAll($quantity);

        if (count($candidates) < $quantity) {
            throw new \RuntimeException('Insufficient available serial items for reservation.');
        }

        $ids = array_map(static fn(array $row): int => (int) $row['product_item_id'], $candidates);
        $serials = array_map(static fn(array $row): string => (string) $row['serial_number'], $candidates);

        $this->db->table($this->table)
            ->whereIn('product_item_id', $ids)
            ->update([
                'status' => 'reserved',
                'reservation_id' => $reservationId,
                'reserved_until' => $reservedUntil,
                'transaction_id' => null,
                'sold_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $serials;
    }

    public function sellInStockItems(int $productId, int $quantity, int $transactionId): array
    {
        if ($quantity <= 0) {
            return [];
        }

        $candidates = $this->where('product_id', $productId)
            ->where('status', 'in_stock')
            ->orderBy('product_item_id', 'ASC')
            ->findAll($quantity);

        if (count($candidates) < $quantity) {
            throw new \RuntimeException('Insufficient serial items in stock to complete sale.');
        }

        return $this->markItemsAsSold($candidates, $transactionId);
    }

    public function sellReservedItems(int $reservationId, int $productId, int $quantity, int $transactionId): array
    {
        if ($quantity <= 0) {
            return [];
        }

        $candidates = $this->where('reservation_id', $reservationId)
            ->where('product_id', $productId)
            ->where('status', 'reserved')
            ->orderBy('product_item_id', 'ASC')
            ->findAll($quantity);

        if (count($candidates) < $quantity) {
            throw new \RuntimeException('Insufficient reserved serial items to complete sale.');
        }

        return $this->markItemsAsSold($candidates, $transactionId);
    }

    public function releaseReservationItems(int $reservationId): int
    {
        $rows = $this->where('reservation_id', $reservationId)
            ->where('status', 'reserved')
            ->findAll();

        if (empty($rows)) {
            return 0;
        }

        $ids = array_map(static fn(array $row): int => (int) $row['product_item_id'], $rows);

        $this->db->table($this->table)
            ->whereIn('product_item_id', $ids)
            ->update([
                'status' => 'in_stock',
                'reservation_id' => null,
                'reserved_until' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return count($ids);
    }

    public function releaseExpiredPartialReservations(string $cutoffDateTime): int
    {
        $rows = $this->where('status', 'reserved')
            ->where('reserved_until IS NOT NULL', null, false)
            ->where('reserved_until <=', $cutoffDateTime)
            ->findAll();

        if (empty($rows)) {
            return 0;
        }

        $ids = array_map(static fn(array $row): int => (int) $row['product_item_id'], $rows);

        $this->db->table($this->table)
            ->whereIn('product_item_id', $ids)
            ->update([
                'status' => 'in_stock',
                'reservation_id' => null,
                'reserved_until' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return count($ids);
    }

    public function syncProductStock(int $productId): int
    {
        $inStock = $this->where('product_id', $productId)
            ->where('status', 'in_stock')
            ->countAllResults();

        $product = $this->db->table('products')
            ->select('low_stock_alert')
            ->where('product_id', $productId)
            ->get()
            ->getRowArray();

        $lowStockAlert = (int) ($product['low_stock_alert'] ?? 0);
        $status = 'in_stock';

        if ($inStock <= 0) {
            $status = 'out_of_stock';
        } elseif ($inStock <= $lowStockAlert) {
            $status = 'low_stock';
        }

        $this->db->table('products')
            ->where('product_id', $productId)
            ->update([
                'stock' => $inStock,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $inStock;
    }

    private function createItems(
        int $productId,
        string $productCode,
        int $quantity,
        string $status,
        ?int $reservationId,
        ?string $reservedUntil
    ): array {
        if ($quantity <= 0) {
            return [];
        }

        $productCode = strtoupper(trim($productCode));
        if ($productCode === '') {
            throw new \RuntimeException('Product code is required for serial generation.');
        }

        $nextNumber = $this->getNextSerialNumber($productCode);
        $rows = [];
        $serials = [];
        $now = date('Y-m-d H:i:s');

        for ($i = 0; $i < $quantity; $i++) {
            $serial = sprintf('%s-%03d', $productCode, $nextNumber);

            while ($this->where('serial_number', $serial)->countAllResults() > 0) {
                $nextNumber++;
                $serial = sprintf('%s-%03d', $productCode, $nextNumber);
            }

            $rows[] = [
                'product_id' => $productId,
                'serial_number' => $serial,
                'status' => $status,
                'reservation_id' => $reservationId,
                'reserved_until' => $reservedUntil,
                'transaction_id' => null,
                'sold_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $serials[] = $serial;

            $nextNumber++;
        }

        $this->db->table($this->table)->insertBatch($rows);

        return $serials;
    }

    private function getNextSerialNumber(string $productCode): int
    {
        $latest = $this->db->table($this->table)
            ->select('serial_number')
            ->like('serial_number', $productCode . '-', 'after')
            ->orderBy('product_item_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!empty($latest['serial_number']) && preg_match('/^' . preg_quote($productCode, '/') . '-(\d+)$/', (string) $latest['serial_number'], $matches)) {
            return ((int) $matches[1]) + 1;
        }

        return 1;
    }

    private function markItemsAsSold(array $rows, int $transactionId): array
    {
        $ids = array_map(static fn(array $row): int => (int) $row['product_item_id'], $rows);
        $serials = array_map(static fn(array $row): string => (string) $row['serial_number'], $rows);

        $this->db->table($this->table)
            ->whereIn('product_item_id', $ids)
            ->update([
                'status' => 'sold',
                'transaction_id' => $transactionId,
                'reservation_id' => null,
                'reserved_until' => null,
                'sold_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $serials;
    }
}
