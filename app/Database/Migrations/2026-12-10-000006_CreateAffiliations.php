<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAffiliations extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'organization' => ['type' => 'VARCHAR', 'constraint' => 150],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('affiliations', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('affiliations', true);
    }
}
