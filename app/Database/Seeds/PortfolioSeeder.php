<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Loads the starting portfolio content from Config\Portfolio::$seed.
 * Tables that already have rows are left untouched, so it is safe to re-run.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $seed = config('Portfolio')->seed;
        $now  = date('Y-m-d H:i:s');

        foreach ($seed as $table => $rows) {
            if ($this->db->table($table)->countAllResults() > 0) {
                CLI::write("Skipped {$table}: it already has data.", 'yellow');

                continue;
            }

            $rows = $table === 'profile' ? [$rows] : $rows;

            foreach ($rows as $i => $row) {
                if ($table !== 'profile') {
                    $row['sort_order'] = ($i + 1) * 10;
                }
                $row['created_at'] = $row['updated_at'] = $now;
                $this->db->table($table)->insert($row);
            }

            CLI::write('Seeded ' . $table . ' (' . count($rows) . ' rows).', 'green');
        }
    }
}
