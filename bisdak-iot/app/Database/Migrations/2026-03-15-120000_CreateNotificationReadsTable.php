<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotificationReadsTable extends Migration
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
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'notification_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'read_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addUniqueKey(['user_id', 'notification_key']);
        $this->forge->createTable('notification_reads', true);
    }

    public function down()
    {
        $this->forge->dropTable('notification_reads', true);
    }
}
