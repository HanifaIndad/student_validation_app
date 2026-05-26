<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddManufacturedDateToProductStockBatches extends Migration
{
    public function up()
    {
        try {
            $fields = [
                'manufactured_date' => [
                    'type' => 'DATE',
                    'null' => true,
                    'after' => 'source_ref',
                ],
            ];

            $this->forge->addColumn('product_stock_batches', $fields);
        } catch (\Throwable $e) {
            // Column may already exist.
        }
    }

    public function down()
    {
        $this->forge->dropColumn('product_stock_batches', 'manufactured_date');
    }
}
