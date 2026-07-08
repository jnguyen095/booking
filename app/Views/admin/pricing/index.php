<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Quy Tắc Giá</h6>
                <button class="btn btn-primary btn-sm" id="btnAddRule" data-bs-toggle="modal" data-bs-target="#ruleModal">
                    <i class="bi bi-plus-lg"></i> Thêm Quy Tắc
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle datatable">
                    <thead>
                    <tr><th>Sân</th><th>Loại Ngày</th><th>Giờ</th><th>Giá</th><th>Ưu Tiên</th><th>Hiệu Lực</th><th>Trạng Thái</th><th>Thao Tác</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rules as $rule): ?>
                        <tr>
                            <td><?= $rule['court_id'] ? esc(array_values(array_filter($courts, fn($c) => $c['id'] == $rule['court_id']))[0]['name'] ?? '—') : '<em>Tất Cả Các Sân</em>' ?></td>
                            <td><?= esc(day_type_label($rule['day_type'])) ?><?= $rule['custom_date'] ? ' (' . format_date($rule['custom_date']) . ')' : '' ?></td>
                            <td><?= format_time($rule['start_time']) ?> - <?= format_time($rule['end_time']) ?></td>
                            <td><?= format_money($rule['price']) ?>/giờ</td>
                            <td><?= (int) $rule['priority'] ?></td>
                            <td class="small">
                                <?= $rule['effective_date'] ? format_date($rule['effective_date']) : '—' ?>
                                đến <?= $rule['expiration_date'] ? format_date($rule['expiration_date']) : '—' ?>
                            </td>
                            <td><span class="badge bg-<?= $rule['status'] === 'active' ? 'success' : 'secondary' ?>"><?= $rule['status'] === 'active' ? 'Hoạt động' : 'Ngừng' ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary btn-edit-rule" data-id="<?= $rule['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-danger btn-delete-rule" data-id="<?= $rule['id'] ?>"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h6>Xem Trước Giá</h6>
            <p class="text-muted small">Kiểm tra quy tắc của bạn tính ra giá như thế nào cho một khung giờ cụ thể.</p>
            <div class="mb-2">
                <label class="form-label small">Sân</label>
                <select id="preview_court" class="form-select form-select-sm">
                    <option value="">Tất Cả Sân / Mặc Định</option>
                    <?php foreach ($courts as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label small">Ngày</label>
                <input type="date" id="preview_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <label class="form-label small">Bắt Đầu</label>
                    <input type="time" id="preview_start" class="form-control form-control-sm" value="17:00">
                </div>
                <div class="col-6">
                    <label class="form-label small">Kết Thúc</label>
                    <input type="time" id="preview_end" class="form-control form-control-sm" value="18:00">
                </div>
            </div>
            <button class="btn btn-sm btn-primary w-100" id="btnPreview">Tính Toán</button>
            <div id="previewResult" class="mt-3"></div>
        </div>
    </div>
</div>

<!-- Rule Modal -->
<div class="modal fade" id="ruleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="ruleForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm Quy Tắc Giá</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="ruleFormErrors" class="alert alert-danger d-none"></div>
                <input type="hidden" name="id" id="rule_id">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Sân</label>
                        <select name="court_id" id="rule_court_id" class="form-select">
                            <option value="">Tất Cả Các Sân</option>
                            <?php foreach ($courts as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tên Quy Tắc (tùy chọn)</label>
                        <input type="text" name="name" id="rule_name" class="form-control" placeholder="VD: Giờ Cao Điểm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Loại Ngày</label>
                        <select name="day_type" id="rule_day_type" class="form-select" required>
                            <option value="weekday">Ngày Thường (Thứ 2-6)</option>
                            <option value="weekend">Cuối Tuần (Thứ 7-CN)</option>
                            <option value="holiday">Ngày Lễ</option>
                            <option value="custom_date">Ngày Tùy Chỉnh</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngày Tùy Chỉnh/Lễ</label>
                        <input type="date" name="custom_date" id="rule_custom_date" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Độ Ưu Tiên</label>
                        <input type="number" name="priority" id="rule_priority" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giờ Bắt Đầu</label>
                        <input type="time" name="start_time" id="rule_start_time" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giờ Kết Thúc</label>
                        <input type="time" name="end_time" id="rule_end_time" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá / Giờ</label>
                        <input type="number" name="price" id="rule_price" class="form-control" min="0" step="1000" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trạng Thái</label>
                        <select name="status" id="rule_status" class="form-select">
                            <option value="active">Hoạt Động</option>
                            <option value="inactive">Ngừng Hoạt Động</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ngày Hiệu Lực</label>
                        <input type="date" name="effective_date" id="rule_effective_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ngày Hết Hạn</label>
                        <input type="date" name="expiration_date" id="rule_expiration_date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu Quy Tắc</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const ruleModal = new bootstrap.Modal('#ruleModal');

    $('#btnAddRule').on('click', function () {
        $('#ruleForm')[0].reset();
        $('#rule_id').val('');
        $('#ruleModal .modal-title').text('Thêm Quy Tắc Giá');
        $('#ruleFormErrors').addClass('d-none').empty();
    });

    $('.btn-edit-rule').on('click', function () {
        const id = $(this).data('id');
        $.getJSON('<?= base_url('admin/pricing') ?>/' + id + '/edit', function (res) {
            const r = res.rule;
            $('#rule_id').val(r.id);
            $('#rule_court_id').val(r.court_id || '');
            $('#rule_name').val(r.name);
            $('#rule_day_type').val(r.day_type);
            $('#rule_custom_date').val(r.custom_date);
            $('#rule_priority').val(r.priority);
            $('#rule_start_time').val(r.start_time?.substring(0,5));
            $('#rule_end_time').val(r.end_time?.substring(0,5));
            $('#rule_price').val(r.price);
            $('#rule_status').val(r.status);
            $('#rule_effective_date').val(r.effective_date);
            $('#rule_expiration_date').val(r.expiration_date);
            $('#ruleModal .modal-title').text('Sửa Quy Tắc Giá');
            $('#ruleFormErrors').addClass('d-none').empty();
            ruleModal.show();
        });
    });

    $('#ruleForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#rule_id').val();
        const url = id ? '<?= base_url('admin/pricing') ?>/' + id : '<?= base_url('admin/pricing') ?>';
        $.post(url, $(this).serialize())
            .done(function (res) {
                ruleModal.hide();
                pbToast(res.message);
                setTimeout(() => location.reload(), 600);
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Đã xảy ra lỗi.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#ruleFormErrors').removeClass('d-none').html(msg);
            });
    });

    $('.btn-delete-rule').on('click', function () {
        if (!confirm('Xóa quy tắc giá này?')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/pricing') ?>/' + id + '/delete').done(function (res) {
            pbToast(res.message);
            setTimeout(() => location.reload(), 600);
        });
    });

    $('#btnPreview').on('click', function () {
        $.post('<?= base_url('admin/pricing/calculate-preview') ?>', {
            court_id: $('#preview_court').val(),
            date: $('#preview_date').val(),
            start_time: $('#preview_start').val(),
            end_time: $('#preview_end').val(),
        }).done(function (res) {
            let html = `<div class="alert alert-success py-2 mb-2"><strong>${Number(res.subtotal).toLocaleString()}</strong> cho ${res.duration_hours}h (TB ${Number(res.average_price_per_hour).toLocaleString()}/giờ)</div>`;
            html += '<table class="table table-sm"><tbody>';
            res.breakdown.forEach(b => {
                html += `<tr><td>${b.start_time}-${b.end_time}</td><td>${b.rule_name}</td><td class="text-end">${Number(b.amount).toLocaleString()}</td></tr>`;
            });
            html += '</tbody></table>';
            $('#previewResult').html(html);
        }).fail(function (xhr) {
            $('#previewResult').html(`<div class="alert alert-danger py-2">${xhr.responseJSON?.message || 'Lỗi'}</div>`);
        });
    });
});
</script>
<?= $this->endSection() ?>
