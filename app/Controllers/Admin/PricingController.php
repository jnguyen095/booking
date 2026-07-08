<?php

namespace App\Controllers\Admin;

use App\Repositories\PricingRuleRepository;
use App\Services\CourtService;
use App\Services\PricingService;

/**
 * Module 4 - Pricing Management.
 */
class PricingController extends AdminBaseController
{
    protected PricingRuleRepository $rules;
    protected CourtService $courts;
    protected PricingService $pricing;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->rules   = new PricingRuleRepository();
        $this->courts  = new CourtService();
        $this->pricing = new PricingService();
    }

    public function index()
    {
        return view('admin/pricing/index', [
            'title'  => 'Quản Lý Giá',
            'rules'  => $this->rules->all(),
            'courts' => $this->courts->all(),
        ]);
    }

    protected function rulesValidation(): array
    {
        return [
            'day_type'   => 'required|in_list[weekday,weekend,holiday,custom_date]',
            'start_time' => 'required',
            'end_time'   => 'required',
            'price'      => 'required|decimal|greater_than[0]',
        ];
    }

    public function store()
    {
        if (! $this->validate($this->rulesValidation())) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        if ($this->request->getPost('end_time') <= $this->request->getPost('start_time')) {
            return $this->jsonError('Giờ kết thúc phải sau giờ bắt đầu.', 422);
        }

        $courtId = $this->request->getPost('court_id');

        $id = (new PricingRuleRepository())->create([
            'court_id'        => $courtId !== '' ? $courtId : null,
            'name'            => $this->request->getPost('name'),
            'day_type'        => $this->request->getPost('day_type'),
            'custom_date'     => $this->request->getPost('custom_date') ?: null,
            'start_time'      => $this->request->getPost('start_time'),
            'end_time'        => $this->request->getPost('end_time'),
            'price'           => $this->request->getPost('price'),
            'priority'        => $this->request->getPost('priority') ?: 0,
            'effective_date'  => $this->request->getPost('effective_date') ?: null,
            'expiration_date' => $this->request->getPost('expiration_date') ?: null,
            'status'          => $this->request->getPost('status') ?? 'active',
        ]);

        if (! $id) {
            return $this->jsonError('Không thể tạo quy tắc giá.', 422, ['errors' => $this->rules->errors()]);
        }

        $this->log('create_pricing_rule', 'pricing', "Created pricing rule #{$id}");

        return $this->jsonSuccess('Tạo quy tắc giá thành công.', ['id' => $id]);
    }

    public function edit(int $id)
    {
        $rule = $this->rules->find($id);
        if (! $rule) {
            return $this->jsonError('Không tìm thấy quy tắc giá.', 404);
        }

        return $this->jsonSuccess('', ['rule' => $rule]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rulesValidation())) {
            return $this->jsonError('Dữ liệu không hợp lệ.', 422, ['errors' => $this->validator->getErrors()]);
        }

        if ($this->request->getPost('end_time') <= $this->request->getPost('start_time')) {
            return $this->jsonError('Giờ kết thúc phải sau giờ bắt đầu.', 422);
        }

        $courtId = $this->request->getPost('court_id');

        $ok = $this->rules->update($id, [
            'court_id'        => $courtId !== '' ? $courtId : null,
            'name'            => $this->request->getPost('name'),
            'day_type'        => $this->request->getPost('day_type'),
            'custom_date'     => $this->request->getPost('custom_date') ?: null,
            'start_time'      => $this->request->getPost('start_time'),
            'end_time'        => $this->request->getPost('end_time'),
            'price'           => $this->request->getPost('price'),
            'priority'        => $this->request->getPost('priority') ?: 0,
            'effective_date'  => $this->request->getPost('effective_date') ?: null,
            'expiration_date' => $this->request->getPost('expiration_date') ?: null,
            'status'          => $this->request->getPost('status') ?? 'active',
        ]);

        if (! $ok) {
            return $this->jsonError('Không thể cập nhật quy tắc giá.', 422, ['errors' => $this->rules->errors()]);
        }

        $this->log('update_pricing_rule', 'pricing', "Updated pricing rule #{$id}");

        return $this->jsonSuccess('Cập nhật quy tắc giá thành công.');
    }

    public function delete(int $id)
    {
        $this->rules->delete($id);
        $this->log('delete_pricing_rule', 'pricing', "Deleted pricing rule #{$id}");

        return $this->jsonSuccess('Xóa quy tắc giá thành công.');
    }

    /**
     * AJAX helper so managers can verify how their rules resolve to a price
     * before saving (used by the pricing preview widget).
     */
    public function calculatePreview()
    {
        $courtId   = $this->request->getPost('court_id') ?: null;
        $date      = $this->request->getPost('date');
        $startTime = $this->request->getPost('start_time');
        $endTime   = $this->request->getPost('end_time');

        if (! $date || ! $startTime || ! $endTime) {
            return $this->jsonError('Yêu cầu nhập ngày, giờ bắt đầu và giờ kết thúc.', 422);
        }

        $result = $this->pricing->calculate($courtId ? (int) $courtId : null, $date, $startTime, $endTime);

        return $this->jsonSuccess('', $result);
    }
}
