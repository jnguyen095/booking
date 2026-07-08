<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Chuỗi Đặt Sân Định Kỳ</h6>
        <a href="<?= base_url('admin/recurring-bookings/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Đặt Sân Định Kỳ Mới</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Khách Hàng</th><th>Sân</th><th>Tần Suất</th><th>Giờ</th><th>Khoảng Thời Gian</th><th>Trạng Thái</th><th>Thao Tác</th></tr></thead>
            <tbody>
            <?php foreach ($series as $s): ?>
                <tr>
                    <td><?= (int) $s['id'] ?></td>
                    <td><?= esc($s['customer_name']) ?><br><span class="text-muted small"><?= esc($s['customer_phone']) ?></span></td>
                    <td><?= esc($s['court_name']) ?></td>
                    <td><?= esc(frequency_label($s['frequency'])) ?></td>
                    <td><?= format_time($s['start_time']) ?>-<?= format_time($s['end_time']) ?></td>
                    <td><?= format_date($s['start_date']) ?> - <?= format_date($s['end_date']) ?></td>
                    <td><span class="badge bg-<?= $s['status'] === 'active' ? 'success' : 'secondary' ?>"><?= $s['status'] === 'active' ? 'Đang hoạt động' : ($s['status'] === 'cancelled' ? 'Đã hủy' : 'Đã hoàn thành') ?></span></td>
                    <td>
                        <?php if ($s['status'] === 'active'): ?>
                            <button class="btn btn-sm btn-outline-danger btn-cancel-series" data-id="<?= $s['id'] ?>">Hủy Chuỗi</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($series)): ?>
                <tr><td colspan="8" class="text-center text-muted">Chưa có đặt sân định kỳ nào.</td></tr>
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
    $('.btn-cancel-series').on('click', function () {
        if (!confirm('Hủy chuỗi đặt sân định kỳ này? Các đặt sân hiện có sẽ vẫn giữ nguyên trừ khi bị hủy riêng lẻ.')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/recurring-bookings') ?>/' + id + '/cancel').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 600); });
    });
});
</script>
<?= $this->endSection() ?>
