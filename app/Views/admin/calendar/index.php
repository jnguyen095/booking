<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="small">
            <span class="legend-dot" style="display:inline-block;width:12px;height:12px;background:#dc3545;border-radius:3px;"></span> Đã Đặt
            <span class="legend-dot ms-3" style="display:inline-block;width:12px;height:12px;background:#fd7e14;border-radius:3px;"></span> Chờ Xử Lý
            <span class="legend-dot ms-3" style="display:inline-block;width:12px;height:12px;background:#6c757d;border-radius:3px;"></span> Bảo Trì/Bị Chặn
            <span class="legend-dot ms-3" style="display:inline-block;width:12px;height:12px;background:#198754;border-radius:3px;"></span> Còn Trống (khoảng trống)
        </div>
        <select id="calendarCourtFilter" class="form-select form-select-sm" style="width:200px;">
            <option value="">Tất Cả Các Sân</option>
            <?php foreach ($courts as $c): ?>
                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div id="calendar"></div>
</div>

<!-- Event detail modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi Tiết Đặt Sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventModalBody"></div>
            <div class="modal-footer">
                <a href="#" id="eventModalLink" class="btn btn-primary btn-sm">Xem Chi Tiết Đầy Đủ</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales/vi.global.min.js"></script>
<script>
$(function () {
    const eventModal = new bootstrap.Modal('#eventModal');
    const calendarEl = document.getElementById('calendar');
    const statusLabels = { pending: 'Chờ xử lý', confirmed: 'Đã xác nhận', checked_in: 'Đã nhận sân', completed: 'Hoàn thành', cancelled: 'Đã hủy', expired: 'Hết hạn' };

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'vi',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
        initialView: 'timeGridWeek',
        height: 720,
        nowIndicator: true,
        slotMinTime: '06:00:00',
        slotMaxTime: '23:00:00',
        events: function (info, successCallback, failureCallback) {
            $.getJSON('<?= base_url('admin/calendar/events') ?>', {
                start: info.startStr, end: info.endStr, court_id: $('#calendarCourtFilter').val(),
            }).done(successCallback).fail(failureCallback);
        },
        eventClick: function (info) {
            const p = info.event.extendedProps;
            if (p.type !== 'booking') {
                $('#eventModalBody').html(`<p>${info.event.title}</p>`);
                $('#eventModalLink').addClass('d-none');
            } else {
                $('#eventModalBody').html(`
                    <p><strong>Mã Đặt Sân:</strong> ${p.bookingNo}</p>
                    <p><strong>Khách Hàng:</strong> ${p.customer} (${p.phone})</p>
                    <p><strong>Trạng Thái:</strong> ${statusLabels[p.status] || p.status}</p>
                    <p><strong>Tổng Tiền:</strong> ${Number(p.total).toLocaleString()}</p>
                `);
                $('#eventModalLink').removeClass('d-none').attr('href', '<?= base_url('admin/bookings') ?>/' + p.bookingId);
            }
            eventModal.show();
        },
    });
    calendar.render();

    $('#calendarCourtFilter').on('change', function () { calendar.refetchEvents(); });
});
</script>
<?= $this->endSection() ?>
