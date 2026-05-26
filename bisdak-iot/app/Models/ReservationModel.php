<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\ProductItemModel;

class ReservationModel extends Model
{
    protected $table            = 'reservations';
    protected $primaryKey       = 'reservation_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'reservation_ref',
        'customer_id',
        'customer_name',
        'total_amount',
        'total_items',
        'status',
        'payment_option',
        'payment_reference',
        'payment_receipt',
        'pickup_at',
        'processed_by',
        'processed_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Auto-cancel pending reservations older than the given day threshold.
     */
    public function autoCancelOverduePending(int $days = 2): int
    {
        $days = max(1, $days);

        $partialCutoff = date('Y-m-d H:i:s', strtotime('-24 hours'));
        $generalCutoff = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));

        $rows = $this->db->query(
            "SELECT reservation_id, LOWER(COALESCE(payment_option, '')) AS payment_option\n             FROM reservations\n             WHERE status = 'pending'\n               AND (\n                    (LOWER(COALESCE(payment_option, '')) = 'partial' AND created_at <= ?)\n                    OR\n                    (LOWER(COALESCE(payment_option, '')) <> 'partial' AND created_at <= ?)\n               )",
            [$partialCutoff, $generalCutoff]
        )->getResultArray();

        if (empty($rows)) {
            return 0;
        }

        $partialIds = [];
        $generalIds = [];

        foreach ($rows as $row) {
            $reservationId = (int) ($row['reservation_id'] ?? 0);
            $paymentOption = (string) ($row['payment_option'] ?? '');
            if ($reservationId <= 0) {
                continue;
            }

            if ($paymentOption === 'partial') {
                $partialIds[] = $reservationId;
            } else {
                $generalIds[] = $reservationId;
            }
        }

        $affected = 0;
        $now = date('Y-m-d H:i:s');

        if (!empty($partialIds)) {
            $this->db->table('reservations')
                ->whereIn('reservation_id', $partialIds)
                ->update([
                    'status' => 'expired',
                    'updated_at' => $now,
                ]);
            $affected += count($partialIds);
        }

        if (!empty($generalIds)) {
            $this->db->table('reservations')
                ->whereIn('reservation_id', $generalIds)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => $now,
                ]);
            $affected += count($generalIds);
        }

        $allIds = array_values(array_unique(array_merge($partialIds, $generalIds)));
        $this->releaseReservedItemsForReservations($allIds);

        return $affected;
    }

    public function releaseReservedItems(int $reservationId): void
    {
        if ($reservationId <= 0) {
            return;
        }

        $this->releaseReservedItemsForReservations([$reservationId]);
    }

    /**
     * Generate a unique reservation reference.
     */
    public function generateRef(): string
    {
        do {
            $ref = 'RSV-' . strtoupper(bin2hex(random_bytes(4)));
        } while ($this->where('reservation_ref', $ref)->countAllResults() > 0);

        return $ref;
    }

    /**
     * Get reservation with its items and cashier name.
     */
    public function getWithItems(int $id): ?array
    {
        $this->autoCancelOverduePending();

        $db = \Config\Database::connect();
        $reservation = $db->table('reservations r')
            ->select('r.*, CONCAT(sd.first_name, " ", sd.last_name) AS processed_by_name')
            ->join('staff_details sd', 'sd.user_id = r.processed_by', 'left')
            ->where('r.reservation_id', $id)
            ->get()->getRowArray();

        if (!$reservation) return null;

        $reservation['items'] = $db->table('reservation_items ri')
            ->select('ri.*, p.item_image, c.category_name, el.flavor AS eliquid_flavor, el.nicotine_strength, dp.flavor AS disposable_flavor, vk.color')
            ->join('products p', 'p.product_id = ri.product_id', 'left')
            ->join('categories c', 'c.category_id = p.category_id', 'left')
            ->join('eliquid_details el', 'el.product_id = ri.product_id', 'left')
            ->join('disposable_details dp', 'dp.product_id = ri.product_id', 'left')
            ->join('vape_kit_details vk', 'vk.product_id = ri.product_id', 'left')
            ->where('ri.reservation_id', $id)
            ->get()->getResultArray();

        return $reservation;
    }

    /**
     * Get all reservations with optional status filter, newest first.
     */
    public function getReservations(?string $status = null, int $limit = 50): array
    {
        $this->autoCancelOverduePending();

        $builder = $this->orderBy('created_at', 'DESC');

        if ($status) {
            $builder->where('status', $status);
        }

        return $builder->findAll($limit);
    }

    private function releaseReservedItemsForReservations(array $reservationIds): void
    {
        $reservationIds = array_values(array_filter(array_map('intval', $reservationIds), static fn(int $id): bool => $id > 0));
        if (empty($reservationIds)) {
            return;
        }

        if (!$this->db->tableExists('product_items')) {
            return;
        }

        $productRows = $this->db->table('product_items')
            ->select('DISTINCT product_id', false)
            ->whereIn('reservation_id', $reservationIds)
            ->where('status', 'reserved')
            ->get()
            ->getResultArray();

        $productIds = array_values(array_unique(array_map(static fn(array $row): int => (int) ($row['product_id'] ?? 0), $productRows)));

        $productItemModel = new ProductItemModel();
        foreach ($reservationIds as $reservationId) {
            $productItemModel->releaseReservationItems($reservationId);
        }

        foreach ($productIds as $productId) {
            if ($productId > 0) {
                $productItemModel->syncProductStock($productId);
            }
        }
    }
}
