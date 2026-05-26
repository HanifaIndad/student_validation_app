<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRestockLogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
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
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'old_stock' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'new_stock' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'notes' => [
                'type'    => 'VARCHAR',
                'constraint' => 255,
                'default'    => 'N/A',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey('created_at');
        $this->forge->createTable('restock_logs', true);
    }

    public function down()
    {
        $this->forge->dropTable('restock_logs', true);
    }
}
