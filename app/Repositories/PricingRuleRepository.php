<?php

namespace App\Repositories;

use App\Models\PricingRuleModel;

class PricingRuleRepository
{
    protected PricingRuleModel $model;

    public function __construct()
    {
        $this->model = new PricingRuleModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function all(?int $courtId = null): array
    {
        $builder = $this->model->orderBy('priority', 'DESC')->orderBy('start_time', 'ASC');

        if ($courtId !== null) {
            $builder->where('court_id', $courtId);
        }

        return $builder->findAll();
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model->orderBy('id', 'DESC');

        if (! empty($filters['court_id'])) {
            $builder->where('court_id', $filters['court_id']);
        }
        if (! empty($filters['day_type'])) {
            $builder->where('day_type', $filters['day_type']);
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function getApplicableRules(?int $courtId, string $date): array
    {
        return $this->model->getApplicableRules($courtId, $date);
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
}
