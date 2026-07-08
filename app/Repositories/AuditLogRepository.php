<?php

namespace App\Repositories;

use App\Models\AuditLogModel;

class AuditLogRepository
{
    protected AuditLogModel $model;

    public function __construct()
    {
        $this->model = new AuditLogModel();
    }

    public function log(?int $adminId, string $action, ?string $module = null, ?string $description = null, ?string $ip = null, ?string $userAgent = null): void
    {
        $this->model->insert([
            'admin_id'    => $adminId,
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $ip,
            'user_agent'  => $userAgent ? substr($userAgent, 0, 255) : null,
        ]);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model
            ->select('audit_logs.*, admins.name as admin_name')
            ->join('admins', 'admins.id = audit_logs.admin_id', 'left')
            ->orderBy('audit_logs.id', 'DESC');

        if (! empty($filters['admin_id'])) {
            $builder->where('audit_logs.admin_id', $filters['admin_id']);
        }
        if (! empty($filters['module'])) {
            $builder->where('audit_logs.module', $filters['module']);
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }
}
