<?php

namespace App\Controllers\Admin;

use App\Repositories\RecurringBookingRepository;
use App\Services\CourtService;
use App\Services\RecurringBookingService;

/**
 * Module 8 - Recurring Booking (admin/manager only).
 */
class RecurringBookingController extends AdminBaseController
{
    protected RecurringBookingService $service;
    protected RecurringBookingRepository $repository;
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->service    = new RecurringBookingService();
        $this->repository = new RecurringBookingRepository();
        $this->courts      = new CourtService();
    }

    public function index()
    {
        $result = $this->repository->paginate(15, ['status' => $this->request->getGet('status')]);

        return view('admin/recurring_bookings/index', [
            'title'    => 'Đặt Sân Định Kỳ',
            'series'   => $result['data'],
            'pager'    => $result['pager'],
        ]);
    }

    public function create()
    {
        return view('admin/recurring_bookings/create', [
            'title'  => 'Đặt Sân Định Kỳ Mới',
            'courts' => $this->courts->all(true),
        ]);
    }

    /**
     * AJAX: generate occurrence dates and flag conflicts for manager review
     * (Module 8: "If conflicts exist: Display all conflicts").
     */
    public function preview()
    {
        $courtId   = (int) $this->request->getPost('court_id');
        $frequency = $this->request->getPost('frequency');
        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');
        $startTime = $this->request->getPost('start_time');
        $endTime   = $this->request->getPost('end_time');
        $dayOfWeek = $this->request->getPost('day_of_week');

        $dates = $this->service->generateOccurrenceDates($frequency, $startDate, $endDate, $dayOfWeek !== '' ? (int) $dayOfWeek : null);
        if ($dates === []) {
            return $this->jsonError('Không có lượt lặp nào được tạo cho khoảng thời gian đã chọn.');
        }

        $preview = $this->service->validateOccurrences($courtId, $dates, $startTime, $endTime);

        return $this->jsonSuccess('', [
            'occurrences'      => $preview,
            'total'            => count($preview),
            'conflict_count'   => count(array_filter($preview, static fn ($p) => $p['conflict'])),
        ]);
    }

    public function store()
    {
        $rules = [
            'court_id'    => 'required|integer',
            'frequency'   => 'required|in_list[daily,weekly,monthly]',
            'start_date'  => 'required|valid_date[Y-m-d]',
            'end_date'    => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'name'        => 'required|max_length[150]',
            'phone'       => 'required|min_length[6]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $skipConflicts = $this->request->getPost('conflict_mode') !== 'force';
        $forceOverride = $this->request->getPost('conflict_mode') === 'force' && (bool) $this->currentAdmin['can_override'];

        $customerId = (new \App\Repositories\CustomerRepository())->findOrCreateByPhone(
            $this->request->getPost('phone'),
            $this->request->getPost('name'),
            $this->request->getPost('email')
        )['id'];

        $result = $this->service->createRecurring([
            'court_id'    => $this->request->getPost('court_id'),
            'frequency'   => $this->request->getPost('frequency'),
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'day_of_week' => $this->request->getPost('day_of_week') !== '' ? (int) $this->request->getPost('day_of_week') : null,
            'customer_id' => $customerId,
            'name'        => $this->request->getPost('name'),
            'phone'       => $this->request->getPost('phone'),
            'email'       => $this->request->getPost('email'),
            'notes'       => $this->request->getPost('notes'),
            'created_by'  => $this->currentAdmin['id'],
        ], $skipConflicts, $forceOverride);

        if ($result['success']) {
            $this->log('create_recurring_booking', 'recurring_bookings', $result['message']);
        }

        return $this->jsonResponse($result['success'], $result['message'], $result);
    }

    public function cancel(int $id)
    {
        $result = $this->service->cancelSeries($id);
        $this->log('cancel_recurring_series', 'recurring_bookings', "Cancelled recurring series #{$id}");

        return $this->jsonResponse($result['success'], $result['message']);
    }
}
