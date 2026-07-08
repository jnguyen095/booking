<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\AvailabilityService;

/**
 * GET /api/availability?date=YYYY-MM-DD&court_id=(optional)
 * Module 6 - Court Availability. Powers the AJAX slot grid without page reloads.
 */
class AvailabilityController extends BaseController
{
    protected AvailabilityService $availability;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->availability = new AvailabilityService();
    }

    public function index()
    {
        $date    = $this->request->getGet('date') ?: date('Y-m-d');
        $courtId = $this->request->getGet('court_id');

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->jsonError('Định dạng ngày không hợp lệ. Sử dụng YYYY-MM-DD.', 422);
        }

        $data = $this->availability->getAvailability($date, $courtId ? (int) $courtId : null);

        return $this->jsonSuccess('', ['date' => $date, 'courts' => $data]);
    }
}
