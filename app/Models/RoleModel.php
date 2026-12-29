<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table            = 'roles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_role', 'deskripsi', 'permissions'];
    protected $useTimestamps    = false;

    public function getPermissions(int $roleId): array
    {
        $role = $this->find($roleId);
        if ($role && !empty($role['permissions'])) {
            return json_decode($role['permissions'], true) ?: [];
        }
        return [];
    }
}
