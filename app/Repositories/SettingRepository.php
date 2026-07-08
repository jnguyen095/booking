<?php

namespace App\Repositories;

use App\Models\SettingModel;

class SettingRepository
{
    protected SettingModel $model;

    public function __construct()
    {
        $this->model = new SettingModel();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->model->getValue($key, $default);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->model->setValue($key, $value, $group);
    }

    public function all(): array
    {
        $rows   = $this->model->findAll();
        $result = [];
        foreach ($rows as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }

        return $result;
    }

    public function group(string $group): array
    {
        return $this->model->getGroup($group);
    }
}
