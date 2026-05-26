<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSmartInventorySyncSupport extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('products', [
                'load_cell_platform' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                    'after' => 'weight_tolerance_percent',
                ],
            ]);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }

        try {
            $this->forge->addColumn('shelf_readings', [
                'request_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => 80,
                    'null' => true,
                    'after' => 'shelf2_stocks',
                ],
                'source_device' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                    'after' => 'request_id',
                ],
            ]);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }

        try {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'request_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => 80,
                    'null' => false,
                ],
                'source_device' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'payload_hash' => [
                    'type' => 'CHAR',
                    'constraint' => 64,
                    'null' => true,
                ],
                'status' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'received',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'processed_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('request_id');
            $this->forge->addKey('created_at');
            $this->forge->createTable('sensor_sync_events', true);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }

        try {
            $this->forge->addField([
                'id' => [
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
                'quantity' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'old_stock' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'new_stock' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'platform' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                ],
                'request_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => 80,
                    'null' => true,
                ],
                'source_device' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('product_id');
            $this->forge->addKey('created_at');
            $this->forge->createTable('inferred_sales_logs', true);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }

        try {
            $this->forge->addField([
                'id' => [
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
                'stock_level' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'threshold' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'platform' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                ],
                'request_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => 80,
                    'null' => true,
                ],
                'source_device' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'resolved_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('product_id');
            $this->forge->addKey('resolved_at');
            $this->forge->addKey('created_at');
            $this->forge->createTable('low_stock_alerts', true);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }
    }

    public function down()
    {
        foreach (['request_id', 'source_device'] as $field) {
            try {
                $this->forge->dropColumn('shelf_readings', $field);
            } catch (\Throwable $e) {
                // Column/table might already be missing.
            }
        }

        try {
            $this->forge->dropColumn('products', 'load_cell_platform');
        } catch (\Throwable $e) {
            // Column/table might already be missing.
        }

        foreach (['low_stock_alerts', 'inferred_sales_logs', 'sensor_sync_events'] as $table) {
            try {
                $this->forge->dropTable($table, true);
            } catch (\Throwable $e) {
                // Table might already be missing.
            }
        }
    }
}
