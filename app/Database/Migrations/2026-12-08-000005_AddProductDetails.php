<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductDetails extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'label'        => ['type' => 'VARCHAR', 'constraint' => 40,  'null' => true],
            'short_desc'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ingredients'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'shelf_life'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'storage'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'variants'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'gallery'      => ['type' => 'TEXT', 'null' => true],
            'review_count' => ['type' => 'INT', 'default' => 0],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', [
            'label', 'short_desc', 'ingredients', 'shelf_life',
            'storage', 'variants', 'gallery', 'review_count',
        ]);
    }
}