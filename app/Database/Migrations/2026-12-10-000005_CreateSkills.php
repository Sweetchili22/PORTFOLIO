<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSkills extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'icon'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'code'],
            'items'      => ['type' => 'TEXT', 'null' => true],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('skills', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('skills', true);
    }
}
