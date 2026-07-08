<?php

namespace App\Repositories;

use App\Models\CourtImageModel;

class CourtImageRepository
{
    protected CourtImageModel $model;

    public function __construct()
    {
        $this->model = new CourtImageModel();
    }

    public function forCourt(int $courtId): array
    {
        return $this->model->where('court_id', $courtId)->orderBy('sort_order', 'ASC')->findAll();
    }

    public function primaryForCourt(int $courtId): ?array
    {
        return $this->model->where('court_id', $courtId)->where('is_primary', 1)->first()
            ?? $this->model->where('court_id', $courtId)->orderBy('sort_order', 'ASC')->first();
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function delete(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function unsetPrimaryForCourt(int $courtId): void
    {
        $this->model->where('court_id', $courtId)->set(['is_primary' => 0])->update();
    }

    public function setPrimary(int $id): bool
    {
        return $this->model->update($id, ['is_primary' => 1]);
    }

    public function updateSortOrder(int $id, int $order): bool
    {
        return $this->model->update($id, ['sort_order' => $order]);
    }
}
