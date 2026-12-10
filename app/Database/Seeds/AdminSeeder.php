<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Creates the admin login.
 *
 * Username and password come from .env (admin.username, admin.password).
 * If no password is set, a random one is generated and printed once.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = (string) env('admin.username', 'admin');
        $users    = $this->db->table('users');

        if ($users->where('username', $username)->countAllResults() > 0) {
            CLI::write("Admin user '{$username}' already exists. Skipped.", 'yellow');

            return;
        }

        $password = (string) env('admin.password', '');
        $generated = $password === '';

        if ($generated) {
            $password = bin2hex(random_bytes(6));
        }

        $now = date('Y-m-d H:i:s');
        $users->insert([
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        CLI::write("Created admin user '{$username}'.", 'green');

        if ($generated) {
            CLI::write("Generated password: {$password}  (change it after logging in)", 'yellow');
        }
    }
}
