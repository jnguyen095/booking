<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-1">Quản Lý Đặt Sân Của Bạn</h2>
            <p class="text-muted mb-4">Nhập mã đặt sân và số điện thoại để xem chi tiết hoặc hủy.</p>

            <div class="card p-4">
                <form id="lookupForm">
                    <div class="mb-3">
                        <label class="form-label">Mã Đặt Sân</label>
                        <input type="text" id="bookingNo" class="form-control" placeholder="VD: PB20260703-00001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Điện Thoại</label>
                        <input type="text" id="phone" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Tìm Đặt Sân Của Tôi</button>
                </form>
            </div>

            <div id="resultBox" class="mt-4"></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const apiBase = '<?= base_url('api') ?>';
    const cutoffHours = <?= (int) $cutoffHours ?>;

    $('#lookupForm').on('submit', function (e) {
        e.preventDefault();
        const bookingNo = $('#bookingNo').val().trim();
        const phone = $('#phone').val().trim();

        $.getJSON(apiBase + '/booking/search', { booking_no: bookingNo, phone: phone })
            .done(function (res) { renderBooking(res.booking); })
            .fail(function (xhr) {
                $('#resultBox').html(`<div class="alert alert-danger">${xhr.responseJSON?.message || 'Không tìm thấy đặt sân.'}</div>`);
            });
    });

    function renderBooking(b) {
        const cancellable = !['cancelled', 'completed', 'expired'].includes(b.status);
        let html = `<div class="card p-4">
            <h5 class="mb-1">${b.booking_no}</h5>
            <p class="mb-2">${badgeFor(b.status)}</p>
            <table class="table table-sm mb-3">
                <tr><th>Sân</th><td>${b.court_name}</td></tr>
                <tr><th>Ngày</th><td>${b.booking_date}</td></tr>
                <tr><th>Giờ</th><td>${b.start_time.substring(0,5)} - ${b.end_time.substring(0,5)}</td></tr>
                <tr><th>Tổng Tiền</th><td>${Number(b.total).toLocaleString()}</td></tr>
            </table>`;
        if (cancellable) {
            html += `<div class="alert alert-warning small">Việc hủy đặt sân phải được thực hiện trước ít nhất ${cutoffHours} giờ so với giờ đặt sân.</div>
                <button class="btn btn-outline-danger w-100" id="btnCancelBooking">Hủy Đặt Sân Này</button>`;
        }
        html += `</div>`;
        $('#resultBox').html(html);

        $('#btnCancelBooking').on('click', function () {
            if (!confirm('Bạn có chắc chắn muốn hủy đặt sân này không?')) return;
            $.ajax({
                url: apiBase + '/booking/cancel',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ booking_no: b.booking_no, phone: $('#phone').val().trim() }),
            }).done(function (res) {
                pbToast(res.message);
                $('#lookupForm').trigger('submit');
            }).fail(function (xhr) {
                pbToast(xhr.responseJSON?.message || 'Không thể hủy đặt sân.', 'danger');
            });
        });
    }

    function badgeFor(status) {
        const map = { pending: 'warning', confirmed: 'primary', checked_in: 'info', completed: 'success', cancelled: 'danger', expired: 'secondary' };
        const labels = { pending: 'Chờ xử lý', confirmed: 'Đã xác nhận', checked_in: 'Đã nhận sân', completed: 'Hoàn thành', cancelled: 'Đã hủy', expired: 'Hết hạn' };
        const cls = map[status] || 'secondary';
        return `<span class="badge bg-${cls}">${labels[status] || status}</span>`;
    }
});
</script>
<?= $this->endSection() ?>
