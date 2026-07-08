<?php

namespace App\Repositories;

use App\Models\AdminModel;

class AdminRepository
{
    protected AdminModel $model;

    public function __construct()
    {
        $this->model = new AdminModel();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        return $this->model->where('username', $username)->first() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->model->where('email', $email)->first() ?: null;
    }

    public function findByValidResetToken(string $token): ?array
    {
        return $this->model->where('reset_token', $token)
            ->where('reset_token_expires_at >', date('Y-m-d H:i:s'))
            ->first() ?: null;
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function paginate(int $perPage): array
    {
        $data = $this->model->orderBy('id', 'DESC')->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function recordLogin(int $id, string $ip): void
    {
        $this->model->update($id, ['last_login_at' => date('Y-m-d H:i:s'), 'last_login_ip' => $ip]);
    }

    public function errors(): array
    {
        return $this->model->errors();
    }
}
