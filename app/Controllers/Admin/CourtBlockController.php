<?php

namespace App\Controllers\Admin;

use App\Services\CourtBlockService;
use App\Services\CourtService;

/**
 * Module 10 - Court Blocking.
 */
class CourtBlockController extends AdminBaseController
{
    protected CourtBlockService $blocks;
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->blocks = new CourtBlockService();
        $this->courts = new CourtService();
    }

    public function index()
    {
        $result = $this->blocks->paginate(15, ['court_id' => $this->request->getGet('court_id')]);

        return view('admin/court_blocks/index', [
            'title'  => 'Chặn Sân',
            'blocks' => $result['data'],
            'pager'  => $result['pager'],
            'courts' => $this->courts->all(),
        ]);
    }

    public function store()
    {
        $rules = [
            'court_id'     => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'reason_type'  => 'required|in_list[maintenance,tournament,private_event,cleaning,other]',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $result = $this->blocks->createBlock([
            'court_id'     => $this->request->getPost('court_id'),
            'booking_date' => $this->request->getPost('booking_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'reason_type'  => $this->request->getPost('reason_type'),
            'reason'       => $this->request->getPost('reason'),
            'created_by'   => $this->currentAdmin['id'],
        ]);

        if (! $result['success']) {
            return $this->jsonError($result['message'], 422);
        }

        $this->log('create_court_block', 'court_blocks', $result['message']);

        return $this->jsonSuccess($result['message'], $result);
    }

    public function delete(int $id)
    {
        $this->blocks->deleteBlock($id);
        $this->log('delete_court_block', 'court_blocks', "Deleted court block #{$id}");

        return $this->jsonSuccess('Xóa khóa chặn thành công.');
    }
}
