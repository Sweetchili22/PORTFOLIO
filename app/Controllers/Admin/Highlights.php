<?php

namespace App\Controllers\Admin;

use App\Models\HighlightModel;

class Highlights extends CrudController
{
    protected string $modelClass = HighlightModel::class;
    protected string $slug       = 'highlights';
    protected string $title      = 'Highlights';
    protected string $singular   = 'Highlight';
    protected array $columns     = ['title' => 'Title', 'subtitle' => 'Subtitle'];
    protected array $fields      = [
        'title'      => ['label' => 'Title', 'type' => 'text', 'help' => 'Shown large, e.g. "4th Year".'],
        'subtitle'   => ['label' => 'Subtitle', 'type' => 'text'],
        'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'help' => 'Lower numbers show first.'],
    ];
}
