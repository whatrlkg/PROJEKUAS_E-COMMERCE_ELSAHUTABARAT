<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TrackingTables extends Migration
{
    public function up()
    {
        // Kapan tiap status pesanan terjadi
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'order_id'   => ['type' => 'INT'],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->createTable('order_events');

        // Data kurir yang mengantar
        $this->forge->addColumn('orders', [
            'courier_name'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'courier_plate' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['courier_name', 'courier_plate']);
        $this->forge->dropTable('order_events', true);
    }
}