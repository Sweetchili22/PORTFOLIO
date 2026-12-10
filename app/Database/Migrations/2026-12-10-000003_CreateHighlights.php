<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHighlights extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'subtitle'   => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => ''],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('highlights', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('highlights', true);
    }
}
