<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['username', 'password_hash'];

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}
