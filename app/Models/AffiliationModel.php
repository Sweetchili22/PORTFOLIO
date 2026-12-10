<?php

namespace App\Models;

class AffiliationModel extends OrderedModel
{
    protected $table           = 'affiliations';
    protected $allowedFields   = ['organization', 'title', 'sort_order'];
    protected $validationRules = [
        'organization' => 'required|max_length[150]',
        'title'        => 'permit_empty|max_length[100]',
        'sort_order'   => 'permit_empty|integer',
    ];
}
