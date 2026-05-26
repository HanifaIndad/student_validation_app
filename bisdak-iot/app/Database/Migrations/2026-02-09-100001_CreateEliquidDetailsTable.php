<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEliquidDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'eliquid_id' => [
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
            'ml' => [
                'type'       => 'INT',
                'constraint' => 11,
                'comment'    => 'Volume in milliliters',
            ],
            'flavor' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],  
            'nicotine_strength' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'comment'    => 'Nicotine strength (e.g. 3mg, 6mg)',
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

        $this->forge->addKey('eliquid_id', true);
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('eliquid_details');
    }

    public function down()
    {
        $this->forge->dropTable('eliquid_details');
    }
}
