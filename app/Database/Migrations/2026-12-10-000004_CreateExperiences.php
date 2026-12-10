<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExperiences extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'organization' => ['type' => 'VARCHAR', 'constraint' => 200],
            'tag'          => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => ''],
            'points'       => ['type' => 'TEXT', 'null' => true],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('experiences', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('experiences', true);
    }
}
