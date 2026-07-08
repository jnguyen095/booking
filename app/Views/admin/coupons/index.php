<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Mã Giảm Giá</h6>
        <button class="btn btn-primary btn-sm" id="btnAddCoupon" data-bs-toggle="modal" data-bs-target="#couponModal"><i class="bi bi-plus-lg"></i> Thêm Mã</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable">
            <thead><tr><th>Mã</th><th>Loại</th><th>Giá Trị</th><th>Đã Dùng</th><th>Hết Hạn</th><th>Trạng Thái</th><th>Thao Tác</th></tr></thead>
            <tbody>
            <?php foreach ($coupons as $c): ?>
                <tr>
                    <td><code><?= esc($c['code']) ?></code></td>
                    <td><?= $c['type'] === 'percent' ? 'Phần trăm' : 'Số tiền cố định' ?></td>
                    <td><?= $c['type'] === 'percent' ? $c['value'] . '%' : format_money($c['value']) ?></td>
                    <td><?= (int) $c['used_count'] ?> / <?= $c['usage_limit'] ?? '&infin;' ?></td>
                    <td><?= $c['expiration_date'] ? format_date($c['expiration_date']) : 'Không giới hạn' ?></td>
                    <td><span class="badge bg-<?= $c['status'] === 'active' ? 'success' : 'secondary' ?>"><?= $c['status'] === 'active' ? 'Hoạt động' : 'Ngừng' ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary btn-edit-coupon" data-id="<?= $c['id'] ?>"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger btn-delete-coupon" data-id="<?= $c['id'] ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="couponModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="couponForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm Mã Giảm Giá</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="couponFormErrors" class="alert alert-danger d-none"></div>
                <input type="hidden" name="id" id="coupon_id">
                <div class="mb-2">
                    <label class="form-label small">Mã</label>
                    <input type="text" name="code" id="coupon_code" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Loại</label>
                        <select name="type" id="coupon_type" class="form-select form-select-sm">
                            <option value="percent">Phần Trăm (%)</option>
                            <option value="fixed">Số Tiền Cố Định</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Giá Trị</label>
                        <input type="number" name="value" id="coupon_value" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Giới Hạn Sử Dụng</label>
                        <input type="number" name="usage_limit" id="coupon_usage_limit" class="form-control form-control-sm" placeholder="Không giới hạn">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Ngày Hết Hạn</label>
                        <input type="date" name="expiration_date" id="coupon_expiration_date" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Áp Dụng Cho Sân</label>
                    <select name="applicable_courts[]" id="coupon_courts" class="form-select form-select-sm" multiple data-select2>
                        <?php foreach ($courts as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Để trống để áp dụng cho tất cả các sân.</div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Trạng Thái</label>
                    <select name="status" id="coupon_status" class="form-select form-select-sm">
                        <option value="active">Hoạt Động</option>
                        <option value="inactive">Ngừng Hoạt Động</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu Mã Giảm Giá</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const couponModal = new bootstrap.Modal('#couponModal');

    $('#btnAddCoupon').on('click', function () {
        $('#couponForm')[0].reset();
        $('#coupon_id').val('');
        $('#coupon_courts').val(null).trigger('change');
        $('#couponModal .modal-title').text('Thêm Mã Giảm Giá');
        $('#couponFormErrors').addClass('d-none').empty();
    });

    $('.btn-edit-coupon').on('click', function () {
        const id = $(this).data('id');
        $.getJSON('<?= base_url('admin/coupons') ?>/' + id + '/edit', function (res) {
            const c = res.coupon;
            $('#coupon_id').val(c.id);
            $('#coupon_code').val(c.code);
            $('#coupon_type').val(c.type);
            $('#coupon_value').val(c.value);
            $('#coupon_usage_limit').val(c.usage_limit);
            $('#coupon_expiration_date').val(c.expiration_date);
            $('#coupon_status').val(c.status);
            $('#coupon_courts').val(c.applicable_courts || []).trigger('change');
            $('#couponModal .modal-title').text('Sửa Mã Giảm Giá');
            $('#couponFormErrors').addClass('d-none').empty();
            couponModal.show();
        });
    });

    $('#couponForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#coupon_id').val();
        const url = id ? '<?= base_url('admin/coupons') ?>/' + id : '<?= base_url('admin/coupons') ?>';
        $.post(url, $(this).serialize())
            .done(function (res) { couponModal.hide(); pbToast(res.message); setTimeout(() => location.reload(), 600); })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Đã xảy ra lỗi.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#couponFormErrors').removeClass('d-none').html(msg);
            });
    });

    $('.btn-delete-coupon').on('click', function () {
        if (!confirm('Xóa mã giảm giá này?')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/coupons') ?>/' + id + '/delete').done(res => { pbToast(res.message); setTimeout(() => location.reload(), 600); });
    });
});
</script>
<?= $this->endSection() ?>
