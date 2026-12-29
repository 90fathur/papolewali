<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username', 'password_hash', 'nama_lengkap', 'email', 'role',
        'mfa_pin', 'status', 'last_login'
    ];
    protected $useTimestamps    = true;
}
