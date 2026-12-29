<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['setting_key', 'setting_value'];
    protected $useTimestamps    = true;

    public function getAllKeyValue(): array
    {
        $settings = $this->findAll();
        $result = [];
        foreach ($settings as $s) {
            $result[$s['setting_key']] = $s['setting_value'];
        }
        return $result;
    }

    public function getVal(string $key, string $default = ''): string
    {
        $row = $this->where('setting_key', $key)->first();
        return $row ? (string)$row['setting_value'] : $default;
    }

    public function setVal(string $key, ?string $value): bool
    {
        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            return $this->update($existing['id'], ['setting_value' => $value]);
        }
        return (bool) $this->insert(['setting_key' => $key, 'setting_value' => $value]);
    }
}
