<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;

class BackfillProductSerials extends BaseCommand
{
    protected $group       = 'Inventory';
    protected $name        = 'inventory:backfill-serials';
    protected $description = 'Backfill serial inventory rows for legacy products with existing stock.';

    public function run(array $params)
    {
        $db = db_connect();

        if (!$db->tableExists('products')) {
            CLI::error('Table "products" was not found.');
            return;
        }

        if (!$db->tableExists('product_items')) {
            CLI::error('Table "product_items" was not found. Run migrations first.');
            return;
        }

        $products = $db->table('products')
            ->select('product_id, item_name, product_code, stock, low_stock_alert')
            ->orderBy('product_id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($products)) {
            CLI::write('No products found.', 'yellow');
            return;
        }

        $productsWithNewSerials = 0;
        $insertedSerialRows = 0;
        $normalizedCodes = 0;

        foreach ($products as $product) {
            $productId = (int) ($product['product_id'] ?? 0);
            if ($productId <= 0) {
                continue;
            }

            $productCode = strtoupper(trim((string) ($product['product_code'] ?? '')));
            if (!$this->isValidProductCode($productCode)) {
                $productCode = $this->generateUniqueProductCode($db, $productId);
                if ($productCode === null) {
                    CLI::error(sprintf('Unable to assign product code for product #%d. Code range VPA-000 to VPA-999 is exhausted.', $productId));
                    continue;
                }

                $db->table('products')
                    ->where('product_id', $productId)
                    ->update([
                        'product_code' => $productCode,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                $normalizedCodes++;
            }

            $targetStock = max(0, (int) ($product['stock'] ?? 0));
            $existingCount = $db->table('product_items')
                ->where('product_id', $productId)
                ->countAllResults();

            $toCreate = max(0, $targetStock - $existingCount);

            if ($toCreate > 0) {
                $rows = $this->buildSerialRows($db, $productId, $productCode, $toCreate);
                if (!empty($rows)) {
                    $db->table('product_items')->insertBatch($rows);
                    $productsWithNewSerials++;
                    $insertedSerialRows += count($rows);
                    CLI::write(sprintf(
                        'Product #%d (%s): inserted %d serial row(s).',
                        $productId,
                        (string) ($product['item_name'] ?? 'N/A'),
                        count($rows)
                    ));
                }
            }

            $inStockCount = $db->table('product_items')
                ->where('product_id', $productId)
                ->where('status', 'in_stock')
                ->countAllResults();

            $lowStockAlert = (int) ($product['low_stock_alert'] ?? 0);
            $status = 'in_stock';

            if ($inStockCount <= 0) {
                $status = 'out_of_stock';
            } elseif ($inStockCount <= $lowStockAlert) {
                $status = 'low_stock';
            }

            $db->table('products')
                ->where('product_id', $productId)
                ->update([
                    'stock' => $inStockCount,
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
        }

        CLI::newLine();
        CLI::write('Backfill complete.', 'green');
        CLI::write('Products scanned: ' . count($products));
        CLI::write('Product codes normalized to VPA-000: ' . $normalizedCodes);
        CLI::write('Products with inserted serials: ' . $productsWithNewSerials);
        CLI::write('Total serial rows inserted: ' . $insertedSerialRows);
    }

    private function isValidProductCode(?string $productCode): bool
    {
        return preg_match('/^VPA-[0-9]{3}$/', strtoupper(trim((string) $productCode))) === 1;
    }

    private function generateUniqueProductCode(BaseConnection $db, int $productId): ?string
    {
        $start = max(0, min(999, $productId - 1));

        for ($offset = 0; $offset <= 999; $offset++) {
            $candidateNumber = ($start + $offset) % 1000;
            $candidate = sprintf('VPA-%03d', $candidateNumber);

            $exists = $db->table('products')
                ->where('product_code', $candidate)
                ->where('product_id !=', $productId)
                ->countAllResults();

            if ($exists === 0) {
                return $candidate;
            }
        }

        return null;
    }

    private function buildSerialRows(BaseConnection $db, int $productId, string $productCode, int $toCreate): array
    {
        $latest = $db->table('product_items')
            ->select('serial_number')
            ->like('serial_number', $productCode . '-', 'after')
            ->orderBy('product_item_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $nextNumber = 1;
        if (!empty($latest['serial_number']) && preg_match('/^' . preg_quote($productCode, '/') . '-(\d+)$/', (string) $latest['serial_number'], $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        $rows = [];
        $now = date('Y-m-d H:i:s');

        for ($i = 0; $i < $toCreate; $i++) {
            $serial = sprintf('%s-%03d', $productCode, $nextNumber);

            while ($db->table('product_items')->where('serial_number', $serial)->countAllResults() > 0) {
                $nextNumber++;
                $serial = sprintf('%s-%03d', $productCode, $nextNumber);
            }

            $rows[] = [
                'product_id' => $productId,
                'serial_number' => $serial,
                'status' => 'in_stock',
                'reservation_id' => null,
                'transaction_id' => null,
                'reserved_until' => null,
                'sold_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $nextNumber++;
        }

        return $rows;
    }
}
