<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLoadCellRestockFields extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('products', [
                'unit_weight_grams' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,3',
                    'null' => true,
                    'after' => 'low_stock_alert',
                ],
                'weight_tolerance_percent' => [
                    'type' => 'DECIMAL',
                    'constraint' => '5,2',
                    'null' => false,
                    'default' => 3.00,
                    'after' => 'unit_weight_grams',
                ],
            ]);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }

        try {
            $this->forge->addColumn('restock_logs', [
                'restock_source' => [
                    'type' => 'ENUM',
                    'constraint' => ['manual', 'load_cell'],
                    'default' => 'manual',
                    'after' => 'notes',
                ],
                'measured_weight_grams' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,3',
                    'null' => true,
                    'after' => 'restock_source',
                ],
                'unit_weight_grams' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,3',
                    'null' => true,
                    'after' => 'measured_weight_grams',
                ],
                'tolerance_percent' => [
                    'type' => 'DECIMAL',
                    'constraint' => '5,2',
                    'null' => true,
                    'after' => 'unit_weight_grams',
                ],
                'computed_quantity' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                    'after' => 'tolerance_percent',
                ],
                'load_cell_platform' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                    'after' => 'computed_quantity',
                ],
            ]);
        } catch (\Throwable $e) {
            // Already applied or table missing.
        }
    }

    public function down()
    {
        foreach (['unit_weight_grams', 'weight_tolerance_percent'] as $field) {
            try {
                $this->forge->dropColumn('products', $field);
            } catch (\Throwable $e) {
                // Column/table might already be missing.
            }
        }

        foreach (['restock_source', 'measured_weight_grams', 'unit_weight_grams', 'tolerance_percent', 'computed_quantity', 'load_cell_platform'] as $field) {
            try {
                $this->forge->dropColumn('restock_logs', $field);
            } catch (\Throwable $e) {
                // Column/table might already be missing.
            }
        }
    }
}
