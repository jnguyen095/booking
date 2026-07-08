<?php

namespace App\Controllers;

use App\Services\CourtService;

/**
 * Frontend court listing/detail pages (Section 9: Court Listing, Court Detail).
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
        return view('frontend/courts/index', [
            'title'  => 'Các Sân Của Chúng Tôi',
            'courts' => $this->courts->all(true),
        ]);
    }

    public function show(int $id)
    {
        $court = $this->courts->find($id);
        if (! $court || $court['status'] === 'disabled') {
            return redirect()->to('courts')->with('error', 'Không tìm thấy sân.');
        }

        return view('frontend/courts/show', [
            'title' => $court['name'],
            'court' => $court,
        ]);
    }
}
