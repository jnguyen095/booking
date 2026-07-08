<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3 mb-3">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Tìm Kiếm</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Mã đặt sân, tên, số điện thoại" value="<?= esc($filters['search'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Sân</label>
            <select name="court_id" class="form-select form-select-sm">
                <option value="">Tất Cả</option>
                <?php foreach ($courts as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($filters['court_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Trạng Thái</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Tất Cả</option>
                <?php foreach (['pending','confirmed','checked_in','completed','cancelled','expired'] as $s): ?>
                    <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= booking_status_label($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Từ Ngày</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= esc($filters['date_from'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Đến Ngày</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= esc($filters['date_to'] ?? '') ?>">
        </div>
        <div class="col-md-1">
            <button class="btn btn-primary btn-sm w-100" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Tất Cả Đặt Sân</h6>
        <a href="<?= base_url('admin/bookings/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Đặt Sân Mới</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Mã Đặt Sân</th><th>Khách Hàng</th><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Tổng Tiền</th><th>Trạng Thái</th><th>Thao Tác</th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><a href="<?= base_url('admin/bookings/' . $b['id']) ?>"><?= esc($b['booking_no']) ?></a></td>
                    <td><?= esc($b['customer_name']) ?><br><span class="text-muted small"><?= esc($b['customer_phone']) ?></span></td>
                    <td><?= esc($b['court_name']) ?></td>
                    <td><?= format_date($b['booking_date']) ?></td>
                    <td><?= format_time($b['start_time']) ?>-<?= format_time($b['end_time']) ?></td>
                    <td><?= format_money($b['total']) ?></td>
                    <td><?= booking_status_badge($b['status']) ?></td>
                    <td class="text-nowrap">
                        <?php if (in_array($b['status'], ['pending','confirmed'])): ?>
                            <button class="btn btn-sm btn-outline-success btn-checkin" data-id="<?= $b['id'] ?>" title="Nhận Sân"><i class="bi bi-box-arrow-in-right"></i></button>
                        <?php endif; ?>
                        <?php if ($b['status'] === 'checked_in'): ?>
                            <button class="btn btn-sm btn-outline-primary btn-checkout" data-id="<?= $b['id'] ?>" title="Trả Sân"><i class="bi bi-box-arrow-right"></i></button>
                        <?php endif; ?>
                        <?php if (! in_array($b['status'], ['cancelled','completed','expired'])): ?>
                            <button class="btn btn-sm btn-outline-danger btn-cancel" data-id="<?= $b['id'] ?>" title="Hủy"><i class="bi bi-x-lg"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="8" class="text-center text-muted">Không tìm thấy đặt sân nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links() ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('.btn-checkin').on('click', function () {
        const id = $(this).data('id');
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/check-in').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
    $('.btn-checkout').on('click', function () {
        const id = $(this).data('id');
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/check-out').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
    $('.btn-cancel').on('click', function () {
        if (!confirm('Hủy đặt sân này?')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/bookings') ?>/' + id + '/cancel').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
});
</script>
<?= $this->endSection() ?>
