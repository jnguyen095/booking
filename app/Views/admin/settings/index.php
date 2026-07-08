<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<form action="<?= base_url('admin/settings') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card p-3">
                <h6>Quy Tắc Đặt Sân</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small">Giờ Mở Cửa</label>
                        <input type="time" name="opening_time" class="form-control form-control-sm" value="<?= esc($settings['opening_time']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Giờ Đóng Cửa</label>
                        <input type="time" name="closing_time" class="form-control form-control-sm" value="<?= esc($settings['closing_time']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Khoảng Cách Đặt Sân</label>
                        <select name="booking_interval_minutes" class="form-select form-select-sm">
                            <?php foreach ([15, 30, 60] as $m): ?>
                                <option value="<?= $m ?>" <?= (int) $settings['booking_interval_minutes'] === $m ? 'selected' : '' ?>><?= $m ?> phút</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Số Ngày Đặt Trước</label>
                        <input type="number" name="advance_booking_days" class="form-control form-control-sm" value="<?= esc($settings['advance_booking_days']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Thời Lượng Tối Thiểu (phút)</label>
                        <input type="number" name="min_booking_duration_minutes" class="form-control form-control-sm" value="<?= esc($settings['min_booking_duration_minutes']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Thời Lượng Tối Đa (phút)</label>
                        <input type="number" name="max_booking_duration_minutes" class="form-control form-control-sm" value="<?= esc($settings['max_booking_duration_minutes']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Hạn Hủy Đặt Sân (giờ)</label>
                        <input type="number" name="cancellation_cutoff_hours" class="form-control form-control-sm" value="<?= esc($settings['cancellation_cutoff_hours']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Thời Gian Hết Hạn Chờ Xử Lý (phút)</label>
                        <input type="number" name="pending_booking_expiry_minutes" class="form-control form-control-sm" value="<?= esc($settings['pending_booking_expiry_minutes']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Giá Mặc Định / Giờ</label>
                        <input type="number" name="default_price_per_hour" class="form-control form-control-sm" value="<?= esc($settings['default_price_per_hour'] ?? 0) ?>">
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="guest_recurring_booking_enabled" id="guestRecurring" <?= ($settings['guest_recurring_booking_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="guestRecurring">Cho phép khách tự tạo đặt sân định kỳ</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3 mb-3">
                <h6>Tiền Tệ</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small">Mã Tiền Tệ</label>
                        <input type="text" name="currency" class="form-control form-control-sm" value="<?= esc($settings['currency']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Ký Hiệu Tiền Tệ</label>
                        <input type="text" name="currency_symbol" class="form-control form-control-sm" value="<?= esc($settings['currency_symbol']) ?>">
                    </div>
                </div>
            </div>
            <div class="card p-3">
                <h6>Thông Tin Công Ty</h6>
                <div class="mb-2">
                    <label class="form-label small">Tên Công Ty</label>
                    <input type="text" name="company_name" class="form-control form-control-sm" value="<?= esc($settings['company_name']) ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Số Điện Thoại</label>
                    <input type="text" name="company_phone" class="form-control form-control-sm" value="<?= esc($settings['company_phone'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input type="email" name="company_email" class="form-control form-control-sm" value="<?= esc($settings['company_email'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Địa Chỉ</label>
                    <textarea name="company_address" class="form-control form-control-sm" rows="2"><?= esc($settings['company_address'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-check-lg"></i> Lưu Cài Đặt</button>
</form>
<?= $this->endSection() ?>
