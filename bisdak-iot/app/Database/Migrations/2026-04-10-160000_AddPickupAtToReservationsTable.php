<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPickupAtToReservationsTable extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('reservations', [
                'pickup_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'payment_option',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }
    }

    public function down()
    {
        try {
            $this->forge->dropColumn('reservations', 'pickup_at');
        } catch (\Throwable $e) {
            // Column may already be removed.
        }
    }
}
