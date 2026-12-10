<?php

namespace App\Controllers\Admin;

use App\Models\SkillModel;

class Skills extends CrudController
{
    protected string $modelClass = SkillModel::class;
    protected string $slug       = 'skills';
    protected string $title      = 'Skills';
    protected string $singular   = 'Skill group';
    protected array $columns     = ['title' => 'Group', 'icon' => 'Icon', 'items' => 'Skills'];

    public function __construct()
    {
        $icons = array_keys(config('Portfolio')->icons);

        $this->fields = [
            'title'      => ['label' => 'Group title', 'type' => 'text'],
            'icon'       => ['label' => 'Icon', 'type' => 'select', 'options' => array_combine($icons, array_map('ucfirst', $icons))],
            'items'      => ['label' => 'Skills', 'type' => 'textarea', 'help' => 'One skill per line.'],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'help' => 'Lower numbers show first.'],
        ];
    }
}
