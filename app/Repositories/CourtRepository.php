<?php

namespace App\Repositories;

use App\Models\CourtModel;

class CourtRepository
{
    protected CourtModel $model;

    public function __construct()
    {
        $this->model = new CourtModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findActive(int $id): ?array
    {
        $court = $this->find($id);

        return ($court && $court['status'] !== 'disabled') ? $court : null;
    }

    public function all(bool $activeOnly = false): array
    {
        $builder = $this->model->orderBy('display_order', 'ASC')->orderBy('name', 'ASC');

        if ($activeOnly) {
            $builder->where('status', 'active');
        }

        return $builder->findAll();
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model->orderBy('display_order', 'ASC');

        if (! empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }
        if (! empty($filters['type'])) {
            $builder->where('type', $filters['type']);
        }
        if (! empty($filters['search'])) {
            $builder->groupStart()
                ->like('name', $filters['search'])
                ->orLike('court_number', $filters['search'])
                ->groupEnd();
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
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

    public function errors(): array
    {
        return $this->model->errors();
    }

    public function countByStatus(string $status): int
    {
        return $this->model->where('status', $status)->countAllResults();
    }

    public function countAll(): int
    {
        return $this->model->countAllResults();
    }
}
