<?php

namespace App\Controllers\Admin;

use App\Services\AuditLogService;

/**
 * Security section - Audit Log viewer (Business Rule #11).
 */
class AuditLogController extends AdminBaseController
{
    public function index()
    {
        $service = new AuditLogService();
        $result  = $service->paginate(25, array_filter([
            'admin_id' => $this->request->getGet('admin_id'),
            'module'   => $this->request->getGet('module'),
        ]));

        return view('admin/audit_logs/index', [
            'title' => 'Nhật Ký Hoạt Động',
            'logs'  => $result['data'],
            'pager' => $result['pager'],
        ]);
    }
}
