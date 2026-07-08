<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <i class="bi bi-check-circle-fill text-success" style="font-size:4rem;"></i>
            <h2 class="fw-bold mt-3">Đặt Sân Thành Công!</h2>
            <p class="text-muted">Sân của bạn đã được đặt thành công.</p>

            <div class="card p-4 text-start mt-4">
                <div class="mb-2"><span class="text-muted small">Mã Đặt Sân</span>
                    <h4 class="fw-bold text-success"><?= esc($bookingNo) ?></h4>
                </div>
                <?php if ($booking): ?>
                    <table class="table table-sm mb-0">
                        <tr><th>Sân</th><td><?= esc($booking['court_name']) ?></td></tr>
                        <tr><th>Ngày</th><td><?= format_date($booking['booking_date']) ?></td></tr>
                        <tr><th>Giờ</th><td><?= format_time($booking['start_time']) ?> - <?= format_time($booking['end_time']) ?></td></tr>
                        <tr><th>Tổng Tiền</th><td class="fw-bold"><?= format_money($booking['total']) ?></td></tr>
                        <tr><th>Trạng Thái</th><td><?= booking_status_badge($booking['status']) ?></td></tr>
                    </table>
                <?php else: ?>
                    <p class="text-muted small mb-0">Hãy lưu giữ mã đặt sân và số điện thoại của bạn cẩn thận — bạn sẽ cần cả hai để tra cứu hoặc hủy đặt sân này.</p>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2 justify-content-center mt-4">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Về Trang Chủ</a>
                <a href="<?= base_url('booking-lookup') ?>" class="btn btn-brand">Xem / Quản Lý Đặt Sân</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
