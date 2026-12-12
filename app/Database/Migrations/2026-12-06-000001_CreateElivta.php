<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateElivta extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'points' => ['type' => 'INT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true)->addUniqueKey('email')->createTable('users');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'category' => ['type' => 'VARCHAR', 'constraint' => 30],
            'price' => ['type' => 'INT'],
            'stock' => ['type' => 'INT', 'default' => 0],
            'sold' => ['type' => 'INT', 'default' => 0],
            'rating' => ['type' => 'DECIMAL', 'constraint' => '2,1', 'default' => 4.5],
            'description' => ['type' => 'TEXT', 'null' => true],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true)->createTable('products');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'order_no' => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id' => ['type' => 'INT', 'null' => true],
            'recipient' => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20],
            'address' => ['type' => 'TEXT'],
            'shipping' => ['type' => 'VARCHAR', 'constraint' => 20],
            'shipping_cost' => ['type' => 'INT'],
            'points_used' => ['type' => 'INT', 'default' => 0],
            'points_earned' => ['type' => 'INT', 'default' => 0],
            'total' => ['type' => 'INT'],
            'payment' => ['type' => 'VARCHAR', 'constraint' => 20],
            'status' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Menunggu Pembayaran'],
            'has_custom' => ['type' => 'TINYINT', 'default' => 0],
            'items' => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true)->addUniqueKey('order_no')->createTable('orders');
    }

    public function down()
    {
        foreach (['orders', 'products', 'users'] as $t) $this->forge->dropTable($t, true);
    }
}
