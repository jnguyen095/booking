<?php

namespace App\Repositories;

use App\Models\RecurringBookingModel;

class RecurringBookingRepository
{
    protected RecurringBookingModel $model;

    public function __construct()
    {
        $this->model = new RecurringBookingModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model
            ->select('recurring_bookings.*, customers.name as customer_name, customers.phone as customer_phone, courts.name as court_name')
            ->join('customers', 'customers.id = recurring_bookings.customer_id')
            ->join('courts', 'courts.id = recurring_bookings.court_id')
            ->orderBy('recurring_bookings.id', 'DESC');

        if (! empty($filters['status'])) {
            $builder->where('recurring_bookings.status', $filters['status']);
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function errors(): array
    {
        return $this->model->errors();
    }
}
