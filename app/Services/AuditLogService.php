<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use CodeIgniter\HTTP\IncomingRequest;

/**
 * Records admin actions to the audit log (Business Rule #11, Security section).
 */
class AuditLogService
{
    protected AuditLogRepository $repository;

    public function __construct()
    {
        $this->repository = new AuditLogRepository();
    }

    public function log(string $action, ?string $module = null, ?string $description = null): void
    {
        $request = service('request');
        /** @var IncomingRequest $request */

        $this->repository->log(
            session()->get('admin_id'),
            $action,
            $module,
            $description,
            $request->getIPAddress(),
            $request->getUserAgent()->getAgentString()
        );
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        return $this->repository->paginate($perPage, $filters);
    }
}
