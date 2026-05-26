<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ShelfReadings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'shelf1_weight' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],
            'shelf1_stocks' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],
            'shelf2_weight' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],
            'shelf2_stocks' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('shelf_readings');
    }

    public function down()
    {
        $this->forge->dropTable('shelf_readings');
    }
}
