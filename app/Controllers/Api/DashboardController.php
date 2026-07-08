<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\DashboardService;

/**
 * GET /api/dashboard - protected by the `adminauth` filter (see Routes.php).
 */
class DashboardController extends BaseController
{
    public function index()
    {
        $dashboard = new DashboardService();

        return $this->jsonSuccess('', [
            'summary' => $dashboard->getSummary(),
            'charts'  => $dashboard->getCharts(),
        ]);
    }
}
