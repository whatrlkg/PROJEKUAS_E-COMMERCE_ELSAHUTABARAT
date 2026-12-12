<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CheckoutTables extends Migration
{
    public function up()
    {
        // Alamat tersimpan member
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'user_id'     => ['type' => 'INT'],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Rumah'],
            'recipient'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'address'     => ['type' => 'TEXT'],
            'district'    => ['type' => 'VARCHAR', 'constraint' => 80],
            'city'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'postal_code' => ['type' => 'VARCHAR', 'constraint' => 10],
            'note'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_default'  => ['type' => 'TINYINT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('addresses');

        // Voucher
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'type'         => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'percent'],
            'value'        => ['type' => 'INT'],
            'min_subtotal' => ['type' => 'INT', 'default' => 0],
            'max_discount' => ['type' => 'INT', 'null' => true],
            'expires_at'   => ['type' => 'DATE', 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('vouchers');

        // Data tambahan di pesanan
        $this->forge->addColumn('orders', [
            'courier_note'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'voucher_code'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'voucher_discount' => ['type' => 'INT', 'default' => 0],
            'delivery_date'    => ['type' => 'DATE', 'null' => true],
            'delivery_slot'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', [
            'courier_note', 'voucher_code', 'voucher_discount', 'delivery_date', 'delivery_slot',
        ]);
        $this->forge->dropTable('vouchers', true);
        $this->forge->dropTable('addresses', true);
    }
}