<?php

namespace App\Controllers\Admin;

use App\Models\AffiliationModel;

class Affiliations extends CrudController
{
    protected string $modelClass = AffiliationModel::class;
    protected string $slug       = 'affiliations';
    protected string $title      = 'Affiliations';
    protected string $singular   = 'Affiliation';
    protected array $columns     = ['organization' => 'Organization', 'title' => 'Title'];
    protected array $fields      = [
        'organization' => ['label' => 'Organization', 'type' => 'text'],
        'title'        => ['label' => 'Title / Role', 'type' => 'text'],
        'sort_order'   => ['label' => 'Sort order', 'type' => 'number', 'help' => 'Lower numbers show first.'],
    ];
}
