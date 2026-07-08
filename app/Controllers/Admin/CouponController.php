<?php

namespace App\Controllers\Admin;

use App\Services\CouponService;
use App\Services\CourtService;

/**
 * Module 15 - Promotions (Future Ready).
 */
class CouponController extends AdminBaseController
{
    protected CouponService $coupons;
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->coupons = new CouponService();
        $this->courts  = new CourtService();
    }

    public function index()
    {
        return view('admin/coupons/index', [
            'title'   => 'Mã Giảm Giá & Khuyến Mãi',
            'coupons' => $this->coupons->all(),
            'courts'  => $this->courts->all(),
        ]);
    }

    protected function rules(): array
    {
        return [
            'code'  => 'required|max_length[50]',
            'type'  => 'required|in_list[percent,fixed]',
            'value' => 'required|decimal|greater_than[0]',
        ];
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $result = $this->coupons->create([
            'code'               => strtoupper($this->request->getPost('code')),
            'type'               => $this->request->getPost('type'),
            'value'              => $this->request->getPost('value'),
            'usage_limit'        => $this->request->getPost('usage_limit') ?: null,
            'applicable_courts'  => $this->request->getPost('applicable_courts') ?: null,
            'expiration_date'    => $this->request->getPost('expiration_date') ?: null,
            'status'             => $this->request->getPost('status') ?? 'active',
        ]);

        if (! $result['success']) {
            return $this->jsonError('Không thể tạo mã giảm giá.', 422, ['errors' => $result['errors']]);
        }

        $this->log('create_coupon', 'coupons', "Created coupon #{$result['id']}");

        return $this->jsonSuccess('Tạo mã giảm giá thành công.');
    }

    public function edit(int $id)
    {
        $coupon = $this->coupons->find($id);
        if (! $coupon) {
            return $this->jsonError('Không tìm thấy mã giảm giá.', 404);
        }
        $coupon['applicable_courts'] = $coupon['applicable_courts'] ? json_decode($coupon['applicable_courts'], true) : [];

        return $this->jsonSuccess('', ['coupon' => $coupon]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules())) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        $result = $this->coupons->update($id, [
            'code'               => strtoupper($this->request->getPost('code')),
            'type'               => $this->request->getPost('type'),
            'value'              => $this->request->getPost('value'),
            'usage_limit'        => $this->request->getPost('usage_limit') ?: null,
            'applicable_courts'  => $this->request->getPost('applicable_courts') ?: null,
            'expiration_date'    => $this->request->getPost('expiration_date') ?: null,
            'status'             => $this->request->getPost('status') ?? 'active',
        ]);

        if (! $result['success']) {
            return $this->jsonError('Không thể cập nhật mã giảm giá.', 422, ['errors' => $result['errors']]);
        }

        $this->log('update_coupon', 'coupons', "Updated coupon #{$id}");

        return $this->jsonSuccess('Cập nhật mã giảm giá thành công.');
    }

    public function delete(int $id)
    {
        $this->coupons->delete($id);
        $this->log('delete_coupon', 'coupons', "Deleted coupon #{$id}");

        return $this->jsonSuccess('Xóa mã giảm giá thành công.');
    }
}
