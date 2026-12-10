<?php

namespace App\Models;

class ExperienceModel extends OrderedModel
{
    protected $table           = 'experiences';
    protected $allowedFields   = ['role', 'organization', 'tag', 'points', 'link', 'sort_order'];
    protected $validationRules = [
        'role'         => 'required|max_length[150]',
        'organization' => 'required|max_length[200]',
        'tag'          => 'permit_empty|max_length[50]',
        'points'       => 'permit_empty|max_length[5000]',
        'link'         => 'permit_empty|valid_url_strict[https,http]|max_length[255]',
        'sort_order'   => 'permit_empty|integer',
    ];
}
