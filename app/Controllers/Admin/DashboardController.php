<?php

namespace App\Controllers\Admin;

use App\Services\DashboardService;

/**
 * Module 2 - Dashboard.
 */
class DashboardController extends AdminBaseController
{
    protected DashboardService $dashboard;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->dashboard = new DashboardService();
    }

    public function index()
    {
        return view('admin/dashboard/index', [
            'title'   => 'Bảng Điều Khiển',
            'summary' => $this->dashboard->getSummary(),
        ]);
    }

    public function charts()
    {
        return $this->response->setJSON($this->dashboard->getCharts());
    }
}
