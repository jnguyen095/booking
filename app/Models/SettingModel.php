<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = ['setting_key', 'setting_value', 'setting_group'];

    protected $useTimestamps = false;

    public function getValue(string $key, mixed $default = null): mixed
    {
        $row = $this->where('setting_key', $key)->first();

        return $row['setting_value'] ?? $default;
    }

    public function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        $existing = $this->where('setting_key', $key)->first();

        $payload = [
            'setting_key'   => $key,
            'setting_value' => $value,
            'setting_group' => $group,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->update($existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }

    public function getGroup(string $group): array
    {
        $rows   = $this->where('setting_group', $group)->findAll();
        $result = [];

        foreach ($rows as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }

        return $result;
    }
}
