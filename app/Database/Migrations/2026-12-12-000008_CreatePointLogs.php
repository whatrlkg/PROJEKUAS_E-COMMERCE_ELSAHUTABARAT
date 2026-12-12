<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePointLogs extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'user_id'     => ['type' => 'INT'],
            'order_no'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 150],
            'points'      => ['type' => 'INT'],
            'balance'     => ['type' => 'INT'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('point_logs');
    }

    public function down()
    {
        $this->forge->dropTable('point_logs', true);
    }
}