<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAddressToStaffDetails extends Migration
{
    public function up()
    {
        try {
            $this->forge->addColumn('staff_details', [
                'address' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'phone',
                ],
            ]);
        } catch (\Throwable $e) {
            // Column may already exist.
        }
    }

    public function down()
    {
        try {
            $this->forge->dropColumn('staff_details', 'address');
        } catch (\Throwable $e) {
            // Column may already be missing.
        }
    }
}
