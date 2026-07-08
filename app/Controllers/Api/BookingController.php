<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Services\BookingLockService;
use App\Services\BookingService;
use Config\Services;

/**
 * REST API booking endpoints (Section 6):
 * POST /api/booking, PUT /api/booking/{id}, DELETE /api/booking/{id}, GET /api/booking/search
 * Plus hold/release helpers that back the guest booking widget's concurrency UX (Module 9).
 */
class BookingController extends BaseController
{
    protected BookingService $bookings;
    protected BookingLockService $locks;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->bookings = new BookingService();
        $this->locks    = new BookingLockService();
    }

    /**
     * Places a temporary hold on a slot while the customer fills the form (Module 9).
     */
    public function hold()
    {
        $data  = $this->input();
        $rules = [
            'court_id'     => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'phone'        => 'required|min_length[6]|max_length[20]',
        ];

        $validation = Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($data)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $validation->getErrors()]);
        }

        $result = $this->locks->hold(
            (int) $data['court_id'],
            $data['booking_date'],
            $data['start_time'],
            $data['end_time'],
            $data['phone']
        );

        return $this->jsonResponse($result['success'], $result['message'], $result, $result['success'] ? 200 : 409);
    }

    public function release()
    {
        $data = $this->input();
        if (empty($data['lock_token'])) {
            return $this->jsonError('Yêu cầu nhập lock_token.', 422);
        }

        $this->locks->release($data['lock_token']);

        return $this->jsonSuccess('Đã giải phóng khóa giữ chỗ.');
    }

    public function create()
    {
        $data = $this->input();

        $rules = [
            'court_id'     => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time'   => 'required',
            'end_time'     => 'required',
            'name'         => 'required|max_length[150]',
            'phone'        => 'required|min_length[6]|max_length[20]',
            'email'        => 'permit_empty|valid_email',
        ];

        $validation = Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($data)) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $validation->getErrors()]);
        }

        $data['source'] = 'guest';

        $result = $this->bookings->createBooking($data);

        return $this->jsonResponse($result['success'], $result['message'], $result, $result['success'] ? 201 : 409);
    }

    public function update(int $id)
    {
        $data   = $this->input();
        $result = $this->bookings->updateBooking($id, $data);

        return $this->jsonResponse($result['success'], $result['message'], $result, $result['success'] ? 200 : 409);
    }

    /**
     * Guest cancellation via DELETE /api/booking/{id} is intentionally not
     * supported without proof of identity - guests must cancel via
     * POST /api/booking/cancel with booking_no + phone (Module 13).
     */
    public function delete(int $id)
    {
        if (! session()->get('admin_id')) {
            return $this->jsonError('Sử dụng POST /api/booking/cancel với booking_no và phone để hủy đặt sân.', 403);
        }

        $result = $this->bookings->cancelBooking($id, 'Đã hủy qua API bởi quản trị viên.');

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 409);
    }

    public function cancelByGuest()
    {
        $data = $this->input();
        if (empty($data['booking_no']) || empty($data['phone'])) {
            return $this->jsonError('Yêu cầu nhập booking_no và phone.', 422);
        }

        $result = $this->bookings->cancelBookingAsGuest($data['booking_no'], $data['phone'], $data['reason'] ?? null);

        return $this->jsonResponse($result['success'], $result['message'], [], $result['success'] ? 200 : 409);
    }

    /**
     * GET /api/booking/search?booking_no=PB...&phone=...
     */
    public function search()
    {
        $bookingNo = $this->request->getGet('booking_no');
        $phone     = $this->request->getGet('phone');

        if (! $bookingNo || ! $phone) {
            return $this->jsonError('Yêu cầu tham số booking_no và phone.', 422);
        }

        $booking = $this->bookings->findByBookingNoAndPhone($bookingNo, $phone);

        if (! $booking) {
            return $this->jsonError('Không tìm thấy đặt sân khớp với mã đặt sân và số điện thoại đó.', 404);
        }

        return $this->jsonSuccess('', ['booking' => $booking]);
    }
}
