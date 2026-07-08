<?php

namespace App\Services;

use App\Repositories\CouponRepository;

/**
 * Module 15 - Promotions (Future Ready). Coupons can be a percentage or a
 * fixed amount discount, with usage limits, expiration, and court restrictions.
 */
class CouponService
{
    protected CouponRepository $repository;

    public function __construct()
    {
        $this->repository = new CouponRepository();
    }

    /**
     * @return array{success: bool, message: string, discount?: float, coupon_id?: int}
     */
    public function apply(string $code, int $courtId, float $subtotal): array
    {
        $coupon = $this->repository->findValidByCode($code);

        if (! $coupon) {
            return ['success' => false, 'message' => 'Mã giảm giá này không hợp lệ hoặc đã hết hạn.'];
        }

        if (! empty($coupon['applicable_courts']) && ! in_array($courtId, $coupon['applicable_courts'], true)) {
            return ['success' => false, 'message' => 'Mã giảm giá này không áp dụng cho sân đã chọn.'];
        }

        $discount = $coupon['type'] === 'percent'
            ? round($subtotal * ((float) $coupon['value'] / 100), 2)
            : (float) $coupon['value'];

        $discount = min($discount, $subtotal);

        return ['success' => true, 'message' => 'Đã áp dụng mã giảm giá.', 'discount' => $discount, 'coupon_id' => (int) $coupon['id']];
    }

    public function recordUsage(int $couponId): void
    {
        $this->repository->incrementUsage($couponId);
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function find(int $id): ?array
    {
        return $this->repository->find($id);
    }

    public function create(array $data): array
    {
        if (! empty($data['applicable_courts']) && is_array($data['applicable_courts'])) {
            $data['applicable_courts'] = json_encode($data['applicable_courts']);
        }

        $id = $this->repository->create($data);

        return $id ? ['success' => true, 'id' => $id] : ['success' => false, 'errors' => $this->repository->errors()];
    }

    public function update(int $id, array $data): array
    {
        if (isset($data['applicable_courts']) && is_array($data['applicable_courts'])) {
            $data['applicable_courts'] = json_encode($data['applicable_courts']);
        }

        $ok = $this->repository->update($id, $data);

        return $ok ? ['success' => true] : ['success' => false, 'errors' => $this->repository->errors()];
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
