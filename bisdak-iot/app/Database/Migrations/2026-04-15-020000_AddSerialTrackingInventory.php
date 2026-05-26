<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSerialTrackingInventory extends Migration
{
    public function up()
    {
        $db = $this->db;

        try {
            $this->forge->addColumn('products', [
                'product_code' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => true,
                    'after' => 'item_name',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->forge->addColumn('transaction_items', [
                'serial_numbers' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'subtotal',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->forge->addColumn('reservation_items', [
                'serial_numbers' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'subtotal',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->forge->addField([
                'product_item_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'product_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'serial_number' => [
                    'type' => 'VARCHAR',
                    'constraint' => 64,
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['in_stock', 'sold', 'reserved'],
                    'default' => 'in_stock',
                ],
                'reservation_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'transaction_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'reserved_until' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'sold_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('product_item_id', true);
            $this->forge->addUniqueKey('serial_number', 'uniq_product_items_serial_number');
            $this->forge->addKey(['product_id', 'status'], false, false, 'idx_product_items_product_status');
            $this->forge->addKey(['reservation_id', 'status'], false, false, 'idx_product_items_reservation_status');
            $this->forge->addKey(['transaction_id', 'status'], false, false, 'idx_product_items_transaction_status');
            $this->forge->addForeignKey('product_id', 'products', 'product_id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('reservation_id', 'reservations', 'reservation_id', 'SET NULL', 'CASCADE');
            $this->forge->addForeignKey('transaction_id', 'transactions', 'transaction_id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('product_items', true);
        } catch (\Throwable $e) {
            // Table may already exist.
        }

        // Backfill product codes for existing products.
        $products = $db->table('products')
            ->select('product_id, item_name, product_code')
            ->orderBy('product_id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($products as $product) {
            $currentCode = strtoupper(trim((string) ($product['product_code'] ?? '')));
            if (preg_match('/^VPA-[0-9]{3}$/', $currentCode) === 1) {
                continue;
            }

            $nextNumber = max(0, min(999, ((int) ($product['product_id'] ?? 0)) - 1));
            $code = sprintf('VPA-%03d', $nextNumber);

            while (true) {
                $exists = $db->table('products')
                    ->where('product_code', $code)
                    ->where('product_id !=', (int) $product['product_id'])
                    ->countAllResults();

                if ($exists === 0) {
                    break;
                }

                $nextNumber = ($nextNumber + 1) % 1000;
                $code = sprintf('VPA-%03d', $nextNumber);
            }

            $db->table('products')
                ->where('product_id', (int) $product['product_id'])
                ->update([
                    'product_code' => $code,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
        }

        // Backfill per-item stock records from current product stock.
        $products = $db->table('products')
            ->select('product_id, product_code, stock, low_stock_alert')
            ->orderBy('product_id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($products as $product) {
            $productId = (int) ($product['product_id'] ?? 0);
            $stock = (int) ($product['stock'] ?? 0);
            $productCode = strtoupper(trim((string) ($product['product_code'] ?? '')));

            if ($productId <= 0) {
                continue;
            }

            if (preg_match('/^VPA-[0-9]{3}$/', $productCode) !== 1) {
                $nextNumber = max(0, min(999, $productId - 1));
                $productCode = sprintf('VPA-%03d', $nextNumber);

                while (
                    $db->table('products')
                        ->where('product_code', $productCode)
                        ->where('product_id !=', $productId)
                        ->countAllResults() > 0
                ) {
                    $nextNumber = ($nextNumber + 1) % 1000;
                    $productCode = sprintf('VPA-%03d', $nextNumber);
                }

                $db->table('products')
                    ->where('product_id', $productId)
                    ->update([
                        'product_code' => $productCode,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            }

            $existingCount = $db->table('product_items')
                ->where('product_id', $productId)
                ->countAllResults();

            $toCreate = max(0, $stock - $existingCount);
            if ($toCreate > 0) {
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

                    while (
                        $db->table('product_items')->where('serial_number', $serial)->countAllResults() > 0
                    ) {
                        $nextNumber++;
                        $serial = sprintf('%s-%03d', $productCode, $nextNumber);
                    }

                    $rows[] = [
                        'product_id' => $productId,
                        'serial_number' => $serial,
                        'status' => 'in_stock',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    $nextNumber++;
                }

                if (!empty($rows)) {
                    $db->table('product_items')->insertBatch($rows);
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

        // Ensure uniqueness of product_code for future inserts.
        try {
            $db->query('ALTER TABLE products ADD UNIQUE KEY uniq_products_product_code (product_code)');
        } catch (\Throwable $e) {
            // Index may already exist.
        }
    }

    public function down()
    {
        try {
            $this->forge->dropTable('product_items', true);
        } catch (\Throwable $e) {
            // Already dropped.
        }

        try {
            $this->forge->dropColumn('transaction_items', 'serial_numbers');
        } catch (\Throwable $e) {
            // Column may not exist.
        }

        try {
            $this->forge->dropColumn('reservation_items', 'serial_numbers');
        } catch (\Throwable $e) {
            // Column may not exist.
        }

        try {
            $this->db->query('ALTER TABLE products DROP INDEX uniq_products_product_code');
        } catch (\Throwable $e) {
            // Index may not exist.
        }

        try {
            $this->forge->dropColumn('products', 'product_code');
        } catch (\Throwable $e) {
            // Column may not exist.
        }
    }
}
