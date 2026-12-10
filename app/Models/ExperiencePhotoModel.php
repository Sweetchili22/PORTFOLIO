<?php

namespace App\Models;

class ExperiencePhotoModel extends OrderedModel
{
    protected $table           = 'experience_photos';
    protected $allowedFields   = ['experience_id', 'path', 'caption', 'sort_order'];
    protected $validationRules = [
        'experience_id' => 'required|is_natural_no_zero',
        'path'          => 'required|max_length[255]',
        'caption'       => 'permit_empty|max_length[200]',
        'sort_order'    => 'permit_empty|integer',
    ];

    /** Photos of one experience, in display order. */
    public function forExperience(int $experienceId): array
    {
        return $this->where('experience_id', $experienceId)
            ->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    /** Photos of many experiences, grouped by experience id. */
    public function groupedByExperience(): array
    {
        $grouped = [];

        foreach ($this->ordered() as $photo) {
            $grouped[$photo['experience_id']][] = $photo;
        }

        return $grouped;
    }
}
