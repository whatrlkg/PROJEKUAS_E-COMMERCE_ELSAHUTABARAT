<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class AddRole extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', ['role' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'member']]);
    }
    public function down() { $this->forge->dropColumn('users', 'role'); }
}
