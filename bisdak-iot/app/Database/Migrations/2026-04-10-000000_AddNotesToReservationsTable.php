<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNotesToReservationsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reservations', [
            'notes' => ['type' => 'TEXT', 'null' => true, 'after' => 'status'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reservations', 'notes');
    }
}
