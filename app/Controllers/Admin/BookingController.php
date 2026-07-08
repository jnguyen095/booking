<?php

namespace App\Controllers\Admin;

use App\Repositories\BookingRepository;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\CourtService;

/**
 * Module 5 (Manager side) - Booking Management.
 */
class BookingController extends AdminBaseController
{
    protected BookingService $bookingService;
    protected BookingRepository $bookings;
    protected CourtService $courts;
    protected AvailabilityService $availability;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->bookingService = new BookingService();
        $this->bookings       = new BookingRepository();
        $this->courts         = new CourtService();
        $this->availability   = new AvailabilityService();
    }

    public function index()
    {
        $filters = [
            'status'    => $this->request->getGet('status'),
            'court_id'  => $this->request->getGet('court_id'),
            'date_from' => $this->request->getGet('date_from'),
            'date_to'   => $this->request->getGet('date_to'),
            'search'    => $this->request->getGet('search'),
        ];

        $result = $this->bookings->paginate(15, array_filter($filters));

        return view('admin/bookings/index', [
            'title'   => 'Đặt Sân',
            'bookings' => $result['data'],
            'pager'   => $result['pager'],
            'courts'  => $this->courts->all(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/bookings/create', [
            'title'  => 'Đặt Sân Mới',
            'courts' => $this->courts->all(true),
        ]);
    }

    public function store()
    {
        $rules = [
            'court_id'     => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'name'         => 'required|max_length[150]',
            'phone'        => 'required|min_length[6]|max_length[20]',
            'email'        => 'permit_empty|valid_email',
        ];

        if (! $this->validate($rules)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $override = (bool) $this->request->getPost('override_conflict') && (bool) $this->currentAdmin['can_override'];

        $result = $this->bookingService->createBooking([
            'court_id'     => $this->request->getPost('court_id'),
            'booking_date' => $this->request->getPost('booking_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'name'         => $this->request->getPost('name'),
            'phone'        => $this->request->getPost('phone'),
            'email'        => $this->request->getPost('email'),
            'notes'        => $this->request->getPost('notes'),
            'status'       => $this->request->getPost('status') ?: 'confirmed',
            'source'       => 'admin',
            'created_by'   => $this->currentAdmin['id'],
        ], $override);

        if (! $result['success']) {
            return $this->jsonResponse(false, $result['message'], $result, 409);
        }

        $this->log('create_booking', 'bookings', "Created booking {$result['booking']['booking_no']}" . ($override ? ' (conflict overridden)' : ''));

        return $this->jsonSuccess('Tạo đặt sân thành công.', ['booking' => $result['booking']]);
    }

    public function show(int $id)
    {
        $booking = $this->bookings->findWithDetails($id);
        if (! $booking) {
            return redirect()->to('admin/bookings')->with('error', 'Không tìm thấy đặt sân.');
        }

        return view('admin/bookings/show', ['title' => 'Đặt Sân ' . $booking['booking_no'], 'booking' => $booking]);
    }

    public function edit(int $id)
    {
        $booking = $this->bookings->findWithDetails($id);
        if (! $booking) {
            return $this->jsonError('Không tìm thấy đặt sân.', 404);
        }

        return $this->jsonSuccess('', ['booking' => $booking]);
    }

    public function update(int $id)
    {
        $override = (bool) $this->request->getPost('override_conflict') && (bool) $this->currentAdmin['can_override'];

        $result = $this->bookingService->updateBooking($id, [
            'court_id'     => $this->request->getPost('court_id'),
            'booking_date' => $this->request->getPost('booking_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'notes'        => $this->request->getPost('notes'),
            'status'       => $this->request->getPost('status'),
        ], $override);

        if (! $result['success']) {
            return $this->jsonResponse(false, $result['message'], $result, 409);
        }

        $this->log('update_booking', 'bookings', "Updated booking #{$id}");

        return $this->jsonSuccess('Cập nhật đặt sân thành công.', ['booking' => $result['booking']]);
    }

    public function cancel(int $id)
    {
        $result = $this->bookingService->cancelBooking($id, $this->request->getPost('reason') ?: 'Đã hủy bởi quản lý.');
        if ($result['success']) {
            $this->log('cancel_booking', 'bookings', "Cancelled booking #{$id}");
        }

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 422);
    }

    public function checkIn(int $id)
    {
        $result = $this->bookingService->checkIn($id);
        if ($result['success']) {
            $this->log('checkin_booking', 'bookings', "Checked in booking #{$id}");
        }

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 422);
    }

    public function checkOut(int $id)
    {
        $result = $this->bookingService->checkOut($id);
        if ($result['success']) {
            $this->log('checkout_booking', 'bookings', "Checked out booking #{$id}");
        }

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 422);
    }

    /**
     * AJAX helper for the create/edit form's slot picker.
     */
    public function availability()
    {
        $date    = $this->request->getGet('date') ?: date('Y-m-d');
        $courtId = $this->request->getGet('court_id');

        return $this->jsonSuccess('', ['courts' => $this->availability->getAvailability($date, $courtId ? (int) $courtId : null)]);
    }
}
