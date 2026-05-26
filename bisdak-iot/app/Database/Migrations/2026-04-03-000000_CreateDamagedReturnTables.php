<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDamagedReturnTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'return_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'return_ref' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'transaction_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['damaged'],
                'default' => 'damaged',
            ],
            'action' => [
                'type' => 'ENUM',
                'constraint' => ['replace', 'discard'],
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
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

        $this->forge->addKey('return_id', true);
        $this->forge->addKey('return_ref', false, true);
        $this->forge->addKey('transaction_id');
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('transaction_id', 'transactions', 'transaction_id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('returns', true);

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'return_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'transaction_item_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'quantity' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'condition' => [
                'type' => 'ENUM',
                'constraint' => ['damaged'],
                'default' => 'damaged',
            ],
            'resolution' => [
                'type' => 'ENUM',
                'constraint' => ['replaced', 'disposed'],
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('return_id');
        $this->forge->addKey('transaction_item_id');
        $this->forge->addKey('product_id');
        $this->forge->addForeignKey('return_id', 'returns', 'return_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('transaction_item_id', 'transaction_items', 'item_id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('return_items', true);

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'quantity' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'source' => [
                'type' => 'ENUM',
                'constraint' => ['return'],
                'default' => 'return',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey('source');
        $this->forge->addForeignKey('product_id', 'products', 'product_id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('damaged_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('damaged_items', true);
        $this->forge->dropTable('return_items', true);
        $this->forge->dropTable('returns', true);
    }
}