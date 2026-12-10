<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * The portfolio owner's details. The table holds a single row.
 */
class ProfileModel extends Model
{
    protected $table         = 'profile';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name', 'logo', 'role', 'location', 'school', 'email', 'phone', 'phone_tel',
        'photo', 'cv', 'badge', 'badge_sub', 'lead', 'about', 'contact_text',
        'education_school', 'education_degree', 'education_year',
    ];
    protected $validationRules = [
        'name'             => 'required|max_length[150]',
        'logo'             => 'permit_empty|max_length[50]',
        'role'             => 'permit_empty|max_length[200]',
        'location'         => 'permit_empty|max_length[150]',
        'school'           => 'permit_empty|max_length[150]',
        'email'            => 'permit_empty|valid_email|max_length[150]',
        'phone'            => 'permit_empty|max_length[50]',
        'phone_tel'        => 'permit_empty|regex_match[/^\+?[0-9]{6,20}$/]',
        'badge'            => 'permit_empty|max_length[100]',
        'badge_sub'        => 'permit_empty|max_length[100]',
        'lead'             => 'permit_empty|max_length[2000]',
        'about'            => 'permit_empty|max_length[5000]',
        'contact_text'     => 'permit_empty|max_length[2000]',
        'education_school' => 'permit_empty|max_length[150]',
        'education_degree' => 'permit_empty|max_length[200]',
        'education_year'   => 'permit_empty|max_length[50]',
    ];
    protected $validationMessages = [
        'phone_tel' => ['regex_match' => 'Phone (for dialing) must be digits only, with an optional leading +.'],
    ];

    /** Editable text fields (everything except the uploaded files). */
    public function textFields(): array
    {
        return array_values(array_diff($this->allowedFields, ['photo', 'cv']));
    }

    /** The single profile row, or an empty array before seeding. */
    public function current(): array
    {
        return $this->orderBy('id', 'ASC')->first() ?? [];
    }
}
