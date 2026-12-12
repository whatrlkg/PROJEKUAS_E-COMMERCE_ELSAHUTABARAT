<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserCreatedAt extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->db->query('UPDATE users SET created_at = NOW() WHERE created_at IS NULL');

        // Samakan format nomor HP lama (08xxxxxxxxxx)
        helper('elivta');
        foreach ($this->db->table('users')->select('id, phone')->get()->getResultArray() as $u) {
            if (! empty($u['phone'])) {
                $this->db->table('users')->where('id', $u['id'])->update(['phone' => normalize_phone($u['phone'])]);
            }
        }

        // Nomor HP harus unik. Dilewati kalau masih ada data ganda.
        try {
            $this->db->query('ALTER TABLE users ADD UNIQUE KEY users_phone_unique (phone)');
        } catch (\Throwable $e) {
            log_message('warning', 'Unique key phone dilewati: ' . $e->getMessage());
        }
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'created_at');
    }
}