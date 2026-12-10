<?php

namespace App\Models;

class HighlightModel extends OrderedModel
{
    protected $table           = 'highlights';
    protected $allowedFields   = ['title', 'subtitle', 'sort_order'];
    protected $validationRules = [
        'title'      => 'required|max_length[100]',
        'subtitle'   => 'permit_empty|max_length[150]',
        'sort_order' => 'permit_empty|integer',
    ];
}
