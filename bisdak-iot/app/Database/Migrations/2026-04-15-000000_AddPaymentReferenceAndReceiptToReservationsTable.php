<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentReferenceAndReceiptToReservationsTable extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('reservations', [
                'payment_reference' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'payment_option',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->forge->addColumn('reservations', [
                'payment_receipt' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'payment_reference',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }
    }

    public function down()
    {
        try {
            $this->forge->dropColumn('reservations', 'payment_receipt');
        } catch (\Throwable $e) {
            // Column may already be removed.
        }

        try {
            $this->forge->dropColumn('reservations', 'payment_reference');
        } catch (\Throwable $e) {
            // Column may already be removed.
        }
    }
}