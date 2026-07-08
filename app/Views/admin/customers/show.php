<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h5><?= esc($customer['name']) ?></h5>
            <p class="text-muted mb-1"><i class="bi bi-telephone"></i> <?= esc($customer['phone']) ?></p>
            <p class="text-muted mb-1"><i class="bi bi-envelope"></i> <?= esc($customer['email'] ?: '-') ?></p>
            <p class="mb-3"><?= $customer['is_blacklisted'] ? '<span class="badge bg-danger">Danh Sách Đen</span>' : '<span class="badge bg-success">Bình Thường</span>' ?></p>

            <div class="row text-center mb-3">
                <div class="col-6">
                    <div class="fs-4 fw-bold"><?= (int) $customer['bookings_count'] ?></div>
                    <div class="text-muted small">Lượt Đặt Sân</div>
                </div>
                <div class="col-6">
                    <div class="fs-5 fw-bold"><?= format_money($customer['total_spending']) ?></div>
                    <div class="text-muted small">Tổng Chi Tiêu</div>
                </div>
            </div>

            <form id="notesForm">
                <label class="form-label small">Ghi Chú</label>
                <textarea id="notesInput" class="form-control form-control-sm" rows="3"><?= esc($customer['notes'] ?? '') ?></textarea>
                <button type="submit" class="btn btn-sm btn-outline-primary mt-2">Lưu Ghi Chú</button>
            </form>

            <hr>
            <?php if ($customer['is_blacklisted']): ?>
                <button class="btn btn-sm btn-success w-100" id="btnToggleBlacklist" data-action="0">Gỡ Khỏi Danh Sách Đen</button>
            <?php else: ?>
                <button class="btn btn-sm btn-outline-danger w-100" id="btnToggleBlacklist" data-action="1">Đưa Vào Danh Sách Đen</button>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-3">
            <h6>Lịch Sử Đặt Sân</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead><tr><th>Mã Đặt Sân</th><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Tổng Tiền</th><th>Trạng Thái</th></tr></thead>
                    <tbody>
                    <?php foreach ($customer['bookings'] as $b): ?>
                        <tr>
                            <td><a href="<?= base_url('admin/bookings/' . $b['id']) ?>"><?= esc($b['booking_no']) ?></a></td>
                            <td><?= esc($b['court_name']) ?></td>
                            <td><?= format_date($b['booking_date']) ?></td>
                            <td><?= format_time($b['start_time']) ?>-<?= format_time($b['end_time']) ?></td>
                            <td><?= format_money($b['total']) ?></td>
                            <td><?= booking_status_badge($b['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($customer['bookings'])): ?>
                        <tr><td colspan="6" class="text-center text-muted">Chưa có đặt sân nào.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const id = <?= (int) $customer['id'] ?>;
    $('#notesForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?= base_url('admin/customers') ?>/' + id + '/notes', { notes: $('#notesInput').val() })
            .done(res => pbToast(res.message));
    });

    $('#btnToggleBlacklist').on('click', function () {
        const blacklisted = $(this).data('action');
        let reason = null;
        if (blacklisted == 1) {
            reason = prompt('Lý do đưa vào danh sách đen (tùy chọn):') || '';
        } else if (!confirm('Gỡ khách hàng này khỏi danh sách đen?')) {
            return;
        }
        $.post('<?= base_url('admin/customers') ?>/' + id + '/blacklist', { blacklisted: blacklisted, reason: reason })
            .done(res => { pbToast(res.message); setTimeout(() => location.reload(), 600); });
    });
});
</script>
<?= $this->endSection() ?>
