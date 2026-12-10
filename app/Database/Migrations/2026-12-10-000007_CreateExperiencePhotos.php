<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExperiencePhotos extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'experience_id' => ['type' => 'INT', 'unsigned' => true],
            'path'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption'       => ['type' => 'VARCHAR', 'constraint' => 200, 'default' => ''],
            'sort_order'    => ['type' => 'INT', 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('experience_id');
        // Deleting an experience removes its photo rows too.
        $this->forge->addForeignKey('experience_id', 'experiences', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('experience_photos', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('experience_photos', true);
    }
}
