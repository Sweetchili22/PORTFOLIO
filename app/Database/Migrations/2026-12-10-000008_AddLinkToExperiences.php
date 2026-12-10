<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Optional project link (e.g. a live demo) shown as a button on an experience card.
 */
class AddLinkToExperiences extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('experiences', [
            'link' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => '', 'after' => 'points'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('experiences', 'link');
    }
}
