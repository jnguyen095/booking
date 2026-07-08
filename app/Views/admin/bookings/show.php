<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="fw-bold mb-0"><?= esc($booking['booking_no']) ?></h4>
                    <?= booking_status_badge($booking['status']) ?>
                    <?php if ($booking['conflict_overridden']): ?><span class="badge bg-warning text-dark">Đã Ghi Đè Xung Đột</span><?php endif; ?>
                </div>
                <a href="<?= base_url('admin/bookings') ?>" class="btn btn-sm btn-outline-secondary">Quay Lại</a>
            </div>

            <table class="table table-sm">
                <tr><th style="width:180px">Khách Hàng</th><td><?= esc($booking['customer_name']) ?></td></tr>
                <tr><th>Số Điện Thoại</th><td><?= esc($booking['customer_phone']) ?></td></tr>
                <tr><th>Email</th><td><?= esc($booking['customer_email'] ?: '-') ?></td></tr>
                <tr><th>Sân</th><td><?= esc($booking['court_name']) ?> (<?= esc($booking['court_number']) ?>)</td></tr>
                <tr><th>Ngày</th><td><?= format_date($booking['booking_date']) ?></td></tr>
                <tr><th>Giờ</th><td><?= format_time($booking['start_time']) ?> - <?= format_time($booking['end_time']) ?> (<?= $booking['duration'] ?>h)</td></tr>
                <tr><th>Giá / Giờ</th><td><?= format_money($booking['price']) ?></td></tr>
                <tr><th>Tạm Tính</th><td><?= format_money($booking['subtotal']) ?></td></tr>
                <tr><th>Giảm Giá</th><td><?= format_money($booking['discount']) ?></td></tr>
                <tr><th>Tổng Tiền</th><td class="fw-bold"><?= format_money($booking['total']) ?></td></tr>
                <tr><th>Nguồn</th><td><?= $booking['source'] === 'guest' ? 'Khách' : 'Quản Trị Viên' ?></td></tr>
                <tr><th>Ghi Chú</th><td><?= esc($booking['notes'] ?: '-') ?></td></tr>
                <?php if ($booking['cancelled_at']): ?>
                    <tr><th>Thời Gian Hủy</th><td><?= esc($booking['cancelled_at']) ?></td></tr>
                    <tr><th>Lý Do Hủy</th><td><?= esc($booking['cancellation_reason'] ?: '-') ?></td></tr>
                <?php endif; ?>
            </table>

            <div class="d-flex gap-2 flex-wrap">
                <?php if (in_array($booking['status'], ['pending','confirmed'])): ?>
                    <button class="btn btn-success btn-sm btn-checkin"><i class="bi bi-box-arrow-in-right"></i> Nhận Sân</button>
                <?php endif; ?>
                <?php if ($booking['status'] === 'checked_in'): ?>
                    <button class="btn btn-primary btn-sm btn-checkout"><i class="bi bi-box-arrow-right"></i> Trả Sân</button>
                <?php endif; ?>
                <?php if (! in_array($booking['status'], ['cancelled','completed','expired'])): ?>
                    <button class="btn btn-outline-danger btn-sm btn-cancel"><i class="bi bi-x-lg"></i> Hủy Đặt Sân</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const id = <?= (int) $booking['id'] ?>;
    $('.btn-checkin').on('click', function () {
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/check-in').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
    $('.btn-checkout').on('click', function () {
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/check-out').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
    $('.btn-cancel').on('click', function () {
        if (!confirm('Hủy đặt sân này?')) return;
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/cancel').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
});
</script>
<?= $this->endSection() ?>
