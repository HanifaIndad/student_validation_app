<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationsTables extends Migration
{
    public function up()
    {
        // Reservations table
        $this->forge->addField([
            'reservation_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'reservation_ref' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'customer_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'total_items' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'confirmed', 'completed', 'cancelled', 'expired'], 'default' => 'pending'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'processed_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'processed_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('reservation_id', true);
        $this->forge->addKey('customer_id');
        $this->forge->addKey('status');
        $this->forge->createTable('reservations', true);

        // Reservation items table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'reservation_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'quantity' => ['type' => 'INT', 'constraint' => 11],
            'unit_price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'subtotal' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('reservation_id', 'reservations', 'reservation_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reservation_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('reservation_items', true);
        $this->forge->dropTable('reservations', true);
    }
}
