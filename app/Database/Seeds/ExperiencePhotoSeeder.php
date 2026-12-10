<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Attaches the starting photos (Config\Portfolio::$seedPhotos) to experiences,
 * matched by organization name. Skipped if any photos already exist.
 */
class ExperiencePhotoSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('experience_photos')->countAllResults() > 0) {
            CLI::write('Skipped experience_photos: it already has data.', 'yellow');

            return;
        }

        $now   = date('Y-m-d H:i:s');
        $count = 0;

        foreach (config('Portfolio')->seedPhotos as $organization => $photos) {
            $experience = $this->db->table('experiences')->where('organization', $organization)->get()->getRowArray();

            if ($experience === null) {
                CLI::write("No experience for '{$organization}'. Its photos were skipped.", 'yellow');

                continue;
            }

            foreach ($photos as $i => $photo) {
                $this->db->table('experience_photos')->insert([
                    'experience_id' => $experience['id'],
                    'path'          => $photo['path'],
                    'caption'       => $photo['caption'],
                    'sort_order'    => ($i + 1) * 10,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $count++;
            }
        }

        CLI::write("Seeded experience_photos ({$count} rows).", 'green');
    }
}
