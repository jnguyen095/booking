<?php

namespace App\Repositories;

use App\Models\CustomerModel;

class CustomerRepository
{
    protected CustomerModel $model;

    public function __construct()
    {
        $this->model = new CustomerModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findByPhone(string $phone): ?array
    {
        return $this->model->findByPhone($phone);
    }

    /**
     * Finds an existing customer by phone or creates a new one.
     * Implements Business Rule #3 - phone number uniquely identifies a customer.
     */
    public function findOrCreateByPhone(string $phone, string $name, ?string $email = null, ?string $notes = null): array
    {
        $existing = $this->findByPhone($phone);

        if ($existing) {
            $updates = [];
            if ($name !== '' && $name !== $existing['name']) {
                $updates['name'] = $name;
            }
            if ($email && $email !== $existing['email']) {
                $updates['email'] = $email;
            }
            if ($updates !== []) {
                $this->model->update($existing['id'], $updates);
                $existing = array_merge($existing, $updates);
            }

            return $existing;
        }

        $id = $this->model->insert([
            'name'  => $name,
            'phone' => $phone,
            'email' => $email,
            'notes' => $notes,
        ], true);

        return $this->find((int) $id);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model->orderBy('id', 'DESC');

        if (! empty($filters['search'])) {
            $builder->groupStart()
                ->like('name', $filters['search'])
                ->orLike('phone', $filters['search'])
                ->orLike('email', $filters['search'])
                ->groupEnd();
        }
        if (isset($filters['blacklisted']) && $filters['blacklisted'] !== '') {
            $builder->where('is_blacklisted', (int) $filters['blacklisted']);
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function errors(): array
    {
        return $this->model->errors();
    }

    public function countAll(): int
    {
        return $this->model->countAllResults();
    }
}
