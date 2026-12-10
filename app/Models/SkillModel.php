<?php

namespace App\Models;

class SkillModel extends OrderedModel
{
    protected $table         = 'skills';
    protected $allowedFields = ['title', 'icon', 'items', 'sort_order'];

    protected function initialize(): void
    {
        $icons = implode(',', array_keys(config('Portfolio')->icons));

        $this->validationRules = [
            'title'      => 'required|max_length[100]',
            'icon'       => "required|in_list[{$icons}]",
            'items'      => 'permit_empty|max_length[2000]',
            'sort_order' => 'permit_empty|integer',
        ];
    }
}
