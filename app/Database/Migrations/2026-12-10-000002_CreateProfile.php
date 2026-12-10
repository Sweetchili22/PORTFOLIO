<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProfile extends Migration
{
    public function up(): void
    {
        $str = static fn (int $len = 150): array => ['type' => 'VARCHAR', 'constraint' => $len, 'default' => ''];
        $txt = ['type' => 'TEXT', 'null' => true];

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'             => $str(),
            'logo'             => $str(50),
            'role'             => $str(200),
            'location'         => $str(),
            'school'           => $str(),
            'email'            => $str(),
            'phone'            => $str(50),
            'phone_tel'        => $str(50),
            'photo'            => $str(255),
            'cv'               => $str(255),
            'badge'            => $str(100),
            'badge_sub'        => $str(100),
            'lead'             => $txt,
            'about'            => $txt,
            'contact_text'     => $txt,
            'education_school' => $str(),
            'education_degree' => $str(200),
            'education_year'   => $str(50),
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('profile', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('profile', true);
    }
}
