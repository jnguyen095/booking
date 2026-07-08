<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Chi Tiết Đặt Sân Định Kỳ</h6>
            <form id="recurringForm">
                <div id="formErrors" class="alert alert-danger d-none"></div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small">Sân</label>
                        <select name="court_id" class="form-select form-select-sm" required>
                            <?php foreach ($courts as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Tần Suất</label>
                        <select name="frequency" id="frequency" class="form-select form-select-sm" required>
                            <option value="weekly">Hàng Tuần</option>
                            <option value="daily">Hàng Ngày</option>
                            <option value="monthly">Hàng Tháng</option>
                        </select>
                    </div>
                    <div class="col-md-6" id="dayOfWeekWrap">
                        <label class="form-label small">Ngày Trong Tuần</label>
                        <select name="day_of_week" class="form-select form-select-sm">
                            <option value="0">Chủ Nhật</option>
                            <option value="1">Thứ Hai</option>
                            <option value="2">Thứ Ba</option>
                            <option value="3">Thứ Tư</option>
                            <option value="4" selected>Thứ Năm</option>
                            <option value="5">Thứ Sáu</option>
                            <option value="6">Thứ Bảy</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Ngày Bắt Đầu</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Ngày Kết Thúc</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+1 month')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Giờ Bắt Đầu</label>
                        <input type="time" name="start_time" class="form-control form-control-sm" value="19:00" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Giờ Kết Thúc</label>
                        <input type="time" name="end_time" class="form-control form-control-sm" value="20:00" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Tên Khách Hàng</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Số Điện Thoại</label>
                        <input type="text" name="phone" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Ghi Chú</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="btnPreview">Xem Trước Các Lượt Đặt</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Xem Trước Lượt Đặt</h6>
            <div id="previewResult"><p class="text-muted small">Nhấp "Xem Trước Các Lượt Đặt" để xem các ngày được tạo và các xung đột (nếu có).</p></div>
            <div id="submitArea" class="d-none mt-3">
                <div class="form-check mb-2" id="forceWrap" style="display:none;">
                    <input class="form-check-input" type="checkbox" id="conflictMode">
                    <label class="form-check-label small" for="conflictMode">Vẫn đặt tất cả các lượt, kể cả xung đột (ghi đè)</label>
                </div>
                <button class="btn btn-primary w-100" id="btnSubmit">Tạo Đặt Sân Định Kỳ</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('#frequency').on('change', function () {
        $('#dayOfWeekWrap').toggle($(this).val() === 'weekly');
    });

    $('#btnPreview').on('click', function () {
        $.post('<?= base_url('admin/recurring-bookings/preview') ?>', $('#recurringForm').serialize())
            .done(function (res) {
                let html = `<p class="small">Đã tạo ${res.total} lượt, <strong class="text-danger">${res.conflict_count}</strong> xung đột.</p>`;
                html += '<div style="max-height:300px;overflow-y:auto;"><table class="table table-sm"><tbody>';
                res.occurrences.forEach(o => {
                    html += `<tr class="${o.conflict ? 'table-danger' : ''}"><td>${o.date}</td><td>${o.conflict ? '⚠ ' + o.reason : 'OK'}</td></tr>`;
                });
                html += '</tbody></table></div>';
                $('#previewResult').html(html);
                $('#submitArea').removeClass('d-none');
                $('#forceWrap').toggle(res.conflict_count > 0);
            })
            .fail(function (xhr) {
                $('#previewResult').html(`<div class="alert alert-danger py-2">${xhr.responseJSON?.message || 'Lỗi khi tạo bản xem trước.'}</div>`);
            });
    });

    $('#btnSubmit').on('click', function () {
        const data = $('#recurringForm').serializeArray();
        data.push({ name: 'conflict_mode', value: $('#conflictMode').is(':checked') ? 'force' : 'skip' });
        $.post('<?= base_url('admin/recurring-bookings') ?>', $.param(data))
            .done(function (res) {
                pbToast(res.message);
                setTimeout(() => window.location.href = '<?= base_url('admin/recurring-bookings') ?>', 800);
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Không thể tạo đặt sân định kỳ.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#formErrors').removeClass('d-none').html(msg);
            });
    });
});
</script>
<?= $this->endSection() ?>
