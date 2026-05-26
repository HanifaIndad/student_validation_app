<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReplaceReservationNotesWithPaymentOption extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('reservations', [
                'payment_option' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'status',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->db->query("UPDATE reservations SET payment_option = CASE
                WHEN notes LIKE '%Partial Pay%' THEN 'partial'
                WHEN notes LIKE '%Full Payment%' THEN 'full'
                ELSE payment_option
            END
            WHERE payment_option IS NULL OR payment_option = ''");
        } catch (\Throwable $e) {
            // Legacy notes column may not exist.
        }

        try {
            $this->forge->dropColumn('reservations', 'notes');
        } catch (\Throwable $e) {
            // Column may already be removed.
        }
    }

    public function down()
    {
        try {
            $this->forge->addColumn('reservations', [
                'notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'status',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }

        try {
            $this->db->query("UPDATE reservations SET notes = CASE
                WHEN payment_option = 'partial' THEN 'Payment option: Partial Pay'
                WHEN payment_option = 'full' THEN 'Payment option: Full Payment'
                ELSE notes
            END
            WHERE notes IS NULL OR notes = ''");
        } catch (\Throwable $e) {
            // Notes or payment_option may not exist.
        }

        try {
            $this->forge->dropColumn('reservations', 'payment_option');
        } catch (\Throwable $e) {
            // Column may already be removed.
        }
    }
}
