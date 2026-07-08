<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\CourtService;

/**
 * GET /api/courts, GET /api/courts/{id}
 */
class CourtController extends BaseController
{
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->courts = new CourtService();
    }

    public function index()
    {
        return $this->jsonSuccess('', ['courts' => $this->courts->all(true)]);
    }

    public function show(int $id)
    {
        $court = $this->courts->find($id);
        if (! $court) {
            return $this->jsonError('Không tìm thấy sân.', 404);
        }

        return $this->jsonSuccess('', ['court' => $court]);
    }
}
