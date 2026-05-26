<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveNotesFromProductPriceLogs extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('product_price_logs', 'notes');
    }

    public function down()
    {
        $this->forge->addColumn('product_price_logs', [
            'notes' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'new_price',
            ],
        ]);
    }
}
