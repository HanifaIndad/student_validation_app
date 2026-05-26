<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDisposableDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'disposable_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'puff_count' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'comment'    => 'e.g., 10k, 15k, 20k',
            ],
            'flavor' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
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

        $this->forge->addKey('disposable_id', true);
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('disposable_details');
    }

    public function down()
    {
        $this->forge->dropTable('disposable_details');
    }
}
