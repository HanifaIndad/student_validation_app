<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductStockBatchesTable extends Migration
{
    public function up()
    {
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
            'source_type' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'manual',
            ],
            'source_ref' => [
                'type' => 'VARCHAR',
                'constraint' => 60,
                'null' => true,
            ],
            'expiry_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'manufactured_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'initial_quantity' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'quantity_remaining' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'received_at' => [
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

        $this->forge->addKey('id', true);
        $this->forge->addKey(['product_id', 'expiry_date']);
        $this->forge->addKey(['product_id', 'quantity_remaining']);
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_stock_batches', true);
    }

    public function down()
    {
        $this->forge->dropTable('product_stock_batches', true);
    }
}
