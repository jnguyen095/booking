<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3">
            <h6>1. Chọn Khung Giờ</h6>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label small">Ngày</label>
                    <input type="date" id="bookingDate" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-6">
                    <label class="form-label small">Sân</label>
                    <select id="courtSelect" class="form-select form-select-sm">
                        <?php foreach ($courts as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-2 small">
                <span class="legend-dot" style="display:inline-block;width:10px;height:10px;background:#198754;border-radius:3px;"></span> Còn Trống
                <span class="legend-dot ms-2" style="display:inline-block;width:10px;height:10px;background:#dc3545;border-radius:3px;"></span> Đã Đặt
                <span class="legend-dot ms-2" style="display:inline-block;width:10px;height:10px;background:#fd7e14;border-radius:3px;"></span> Đang Giữ Chỗ
                <span class="legend-dot ms-2" style="display:inline-block;width:10px;height:10px;background:#6c757d;border-radius:3px;"></span> Bảo Trì
                <span class="legend-dot ms-2" style="display:inline-block;width:10px;height:10px;background:#adb5bd;border-radius:3px;"></span> Đã Qua
            </div>
            <div id="slotContainer" class="slot-grid"></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3">
            <h6>2. Khách Hàng &amp; Ghi Chú</h6>
            <form id="bookingForm">
                <div id="formErrors" class="alert alert-danger d-none"></div>
                <div class="mb-2">
                    <label class="form-label small">Khung Giờ Đã Chọn <span class="text-muted">(nhấp nhiều khung giờ liền kề để đặt lâu hơn)</span></label>
                    <input type="text" id="selectedSlotLabel" class="form-control form-control-sm" readonly placeholder="Nhấp vào một khung giờ bên trái">
                    <div class="small text-muted mt-1" id="selectedSlotEstimate"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Họ Tên *</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Số Điện Thoại *</label>
                    <input type="text" name="phone" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Ghi Chú</label>
                    <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Trạng Thái</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="confirmed">Đã Xác Nhận</option>
                        <option value="pending">Chờ Xử Lý</option>
                    </select>
                </div>
                <?php if (session()->get('admin_can_override')): ?>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="override_conflict" id="overrideConflict">
                    <label class="form-check-label small" for="overrideConflict">Ghi đè xung đột (vẫn đặt dù trùng lịch)</label>
                </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary w-100">Tạo Đặt Sân</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    let selectedSlots = []; // chronological, contiguous array of {start, end, price, el}

    function minutesBetween(start, end) {
        const [sh, sm] = start.split(':').map(Number);
        const [eh, em] = end.split(':').map(Number);
        return (eh * 60 + em) - (sh * 60 + sm);
    }

    function loadSlots() {
        $('#slotContainer').html('<p class="text-muted small">Đang tải...</p>');
        selectedSlots = [];
        renderSelectionLabel();

        $.getJSON('<?= base_url('admin/bookings/availability') ?>', { date: $('#bookingDate').val(), court_id: $('#courtSelect').val() }, function (res) {
            const court = res.courts[0];
            if (!court) { $('#slotContainer').html('<p class="text-muted small">Không có dữ liệu.</p>'); return; }
            let html = '';
            court.slots.forEach(function (slot) {
                html += `<div class="slot-btn ${slot.status}" data-start="${slot.start_time}" data-end="${slot.end_time}" data-price="${slot.price ?? ''}">${slot.start_time}</div>`;
            });
            $('#slotContainer').html(html);
            $('.slot-btn.available').on('click', function () {
                toggleSlot($(this));
            });
        });
    }

    // Click a slot adjacent to the current selection to extend it into a
    // longer, continuous booking; click the first/last selected slot again
    // to shrink it; click elsewhere to start a new selection.
    function toggleSlot($el) {
        const start = $el.data('start');
        const end = $el.data('end');
        const price = $el.data('price');
        const idx = selectedSlots.findIndex(s => s.start === start);

        if (idx !== -1) {
            if (idx === 0) {
                selectedSlots.shift();
            } else if (idx === selectedSlots.length - 1) {
                selectedSlots.pop();
            } else {
                selectedSlots = [{ start, end, price, el: $el }];
            }
        } else if (selectedSlots.length === 0) {
            selectedSlots = [{ start, end, price, el: $el }];
        } else if (start === selectedSlots[selectedSlots.length - 1].end) {
            selectedSlots.push({ start, end, price, el: $el });
        } else if (end === selectedSlots[0].start) {
            selectedSlots.unshift({ start, end, price, el: $el });
        } else {
            selectedSlots = [{ start, end, price, el: $el }];
        }

        renderSelectionLabel();
    }

    function renderSelectionLabel() {
        $('.slot-btn.selected').removeClass('selected');
        selectedSlots.forEach(s => s.el.addClass('selected'));

        if (!selectedSlots.length) {
            $('#selectedSlotLabel').val('');
            $('#selectedSlotEstimate').text('');
            return;
        }

        const first = selectedSlots[0], last = selectedSlots[selectedSlots.length - 1];
        const totalHours = selectedSlots.reduce((sum, s) => sum + minutesBetween(s.start, s.end) / 60, 0);
        const totalPrice = selectedSlots.reduce((sum, s) => sum + (Number(s.price) || 0) * (minutesBetween(s.start, s.end) / 60), 0);
        $('#selectedSlotLabel').val(`${first.start} - ${last.end}`);
        $('#selectedSlotEstimate').text(`${selectedSlots.length} khung giờ, ${totalHours}h, ước tính ${Math.round(totalPrice).toLocaleString()}`);
    }

    $('#bookingDate, #courtSelect').on('change', loadSlots);
    loadSlots();

    $('#bookingForm').on('submit', function (e) {
        e.preventDefault();
        if (!selectedSlots.length) { pbToast('Vui lòng chọn khung giờ trước.', 'danger'); return; }

        const start = selectedSlots[0].start;
        const end = selectedSlots[selectedSlots.length - 1].end;

        const data = $(this).serializeArray();
        data.push({ name: 'court_id', value: $('#courtSelect').val() });
        data.push({ name: 'booking_date', value: $('#bookingDate').val() });
        data.push({ name: 'start_time', value: start });
        data.push({ name: 'end_time', value: end });

        $.post('<?= base_url('admin/bookings') ?>', $.param(data))
            .done(function (res) {
                pbToast(res.message);
                setTimeout(() => window.location.href = '<?= base_url('admin/bookings') ?>/' + res.booking.id, 600);
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Không thể tạo đặt sân.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#formErrors').removeClass('d-none').html(msg);
            });
    });
});
</script>
<?= $this->endSection() ?>
