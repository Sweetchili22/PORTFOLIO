<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Base for portfolio list tables that have a sort_order column.
 */
abstract class OrderedModel extends Model
{
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    /** Rows in display order. */
    public function ordered(): array
    {
        return $this->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
    }
}
