<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AuditLogService;

/**
 * Shared base for all Admin Portal controllers. Route filters (`adminauth`)
 * enforce authentication; this class exposes the current admin + a logging
 * helper to subclasses.
 */
abstract class AdminBaseController extends BaseController
{
    protected array $currentAdmin = [];
    protected AuditLogService $auditLog;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->currentAdmin = [
            'id'       => session()->get('admin_id'),
            'username' => session()->get('admin_username'),
            'name'     => session()->get('admin_name'),
            'role'     => session()->get('admin_role'),
            'can_override' => session()->get('admin_can_override'),
        ];

        $this->auditLog = new AuditLogService();
    }

    protected function log(string $action, ?string $module = null, ?string $description = null): void
    {
        $this->auditLog->log($action, $module, $description);
    }
}
