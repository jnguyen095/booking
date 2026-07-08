<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h6>Chặn Một Sân</h6>
            <form id="blockForm">
                <div id="formErrors" class="alert alert-danger d-none"></div>
                <div class="mb-2">
                    <label class="form-label small">Sân</label>
                    <select name="court_id" class="form-select form-select-sm" required>
                        <?php foreach ($courts as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Ngày</label>
                    <input type="date" name="booking_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Bắt Đầu</label>
                        <input type="time" name="start_time" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Kết Thúc</label>
                        <input type="time" name="end_time" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Lý Do</label>
                    <select name="reason_type" class="form-select form-select-sm">
                        <option value="maintenance">Bảo Trì</option>
                        <option value="tournament">Giải Đấu</option>
                        <option value="private_event">Sự Kiện Riêng</option>
                        <option value="cleaning">Vệ Sinh</option>
                        <option value="other">Khác</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Ghi Chú</label>
                    <textarea name="reason" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-sm">Chặn Sân</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-3">
            <h6>Các Khung Giờ Bị Chặn</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead><tr><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Lý Do</th><th>Ghi Chú</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($blocks as $b): ?>
                        <tr>
                            <td><?= esc($b['court_name']) ?></td>
                            <td><?= format_date($b['booking_date']) ?></td>
                            <td><?= format_time($b['start_time']) ?>-<?= format_time($b['end_time']) ?></td>
                            <td><?= esc(reason_type_label($b['reason_type'])) ?></td>
                            <td class="small text-muted"><?= esc($b['reason'] ?: '-') ?></td>
                            <td><button class="btn btn-sm btn-outline-danger btn-delete-block" data-id="<?= $b['id'] ?>"><i class="bi bi-trash"></i></button></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($blocks)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Chưa có khóa chặn nào.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?= $pager->links() ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('#blockForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?= base_url('admin/court-blocks') ?>', $(this).serialize())
            .done(function (res) {
                pbToast(res.message);
                setTimeout(() => location.reload(), 700);
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Không thể tạo khóa chặn.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#formErrors').removeClass('d-none').html(msg);
            });
    });

    $('.btn-delete-block').on('click', function () {
        if (!confirm('Gỡ khóa chặn này?')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/court-blocks') ?>/' + id + '/delete').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 500); });
    });
});
</script>
<?= $this->endSection() ?>
