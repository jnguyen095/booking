<?php

namespace App\Repositories;

use App\Models\CouponModel;

class CouponRepository
{
    protected CouponModel $model;

    public function __construct()
    {
        $this->model = new CouponModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findValidByCode(string $code): ?array
    {
        return $this->model->findValidByCode($code);
    }

    public function all(): array
    {
        return $this->model->orderBy('id', 'DESC')->findAll();
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function incrementUsage(int $id): void
    {
        $this->model->set('used_count', 'used_count + 1', false)->where('id', $id)->update();
    }

    public function errors(): array
    {
        return $this->model->errors();
    }
}
