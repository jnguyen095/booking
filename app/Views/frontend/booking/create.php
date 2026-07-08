<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="fw-bold mb-1">Đặt Sân</h2>
    <p class="text-muted mb-4">Chọn ngày và sân, chọn khung giờ còn trống, và xác nhận đặt sân chỉ trong vài phút. Không cần tài khoản.</p>

    <div class="d-flex gap-4 mb-4 booking-steps flex-wrap">
        <div class="step active" data-step-label="1"><span class="step-badge">1</span> Chọn Khung Giờ</div>
        <div class="step" data-step-label="2"><span class="step-badge">2</span> Thông Tin Của Bạn</div>
        <div class="step" data-step-label="3"><span class="step-badge">3</span> Xác Nhận</div>
    </div>

    <!-- STEP 1: Date / Court / Slot -->
    <div id="step1">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Ngày</label>
                <input type="date" id="bookingDate" class="form-control" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+' . $advanceDays . ' days')) ?>" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Sân</label>
                <select id="courtSelect" class="form-select">
                    <option value="">Tất Cả Các Sân</option>
                    <?php foreach ($courts as $court): ?>
                        <option value="<?= $court['id'] ?>" <?= $selectedCourt && $selectedCourt['id'] == $court['id'] ? 'selected' : '' ?>><?= esc($court['name']) ?> (<?= esc($court['court_number']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3 small">
            <span class="legend-dot" style="background:#198754"></span> Còn Trống
            <span class="legend-dot ms-3" style="background:#dc3545"></span> Đã Đặt
            <span class="legend-dot ms-3" style="background:#fd7e14"></span> Đang Giữ Chỗ
            <span class="legend-dot ms-3" style="background:#6c757d"></span> Bảo Trì
            <span class="legend-dot ms-3" style="background:#adb5bd"></span> Đã Qua
        </div>
        <p class="text-muted small">Mẹo: nhấp vào nhiều khung giờ liền kề để đặt một buổi chơi dài hơn, liên tục.</p>

        <div id="availabilityContainer">
            <p class="text-muted">Đang tải tình trạng còn trống...</p>
        </div>

        <div id="selectionBar" class="card p-3 mt-3 d-none">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="fw-semibold" id="selectionCourtName"></div>
                    <div class="small text-muted" id="selectionRange"></div>
                </div>
                <div class="text-end">
                    <div class="small text-muted">Tổng Tiền Dự Kiến</div>
                    <div class="fw-bold fs-5" id="selectionTotal"></div>
                </div>
                <button type="button" class="btn btn-brand" id="btnContinueSelection">Tiếp Tục <i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <!-- STEP 2: Customer details -->
    <div id="step2" class="d-none">
        <div class="row">
            <div class="col-lg-7">
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Thông Tin Của Bạn</h5>
                        <span class="badge bg-warning text-dark">Giữ chỗ hết hạn sau <span id="countdownBadge">5:00</span></span>
                    </div>
                    <form id="customerForm">
                        <div class="mb-3">
                            <label class="form-label">Họ Tên *</label>
                            <input type="text" id="custName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số Điện Thoại *</label>
                            <input type="text" id="custPhone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (tùy chọn)</label>
                            <input type="email" id="custEmail" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ghi Chú (tùy chọn)</label>
                            <textarea id="custNotes" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mã Giảm Giá (tùy chọn)</label>
                            <input type="text" id="couponCode" class="form-control">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" id="btnBackToStep1">Quay Lại</button>
                            <button type="submit" class="btn btn-brand flex-grow-1">Xem Lại Đặt Sân</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4">
                    <h6>Tóm Tắt Đặt Sân</h6>
                    <div id="summaryBox" class="small"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 3: Review & confirm -->
    <div id="step3" class="d-none">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card p-4">
                    <h5 class="mb-3">Xem Lại &amp; Xác Nhận</h5>
                    <div id="reviewBox" class="small mb-3"></div>
                    <div id="confirmErrors" class="alert alert-danger d-none"></div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" id="btnBackToStep2">Quay Lại</button>
                        <button type="button" class="btn btn-brand flex-grow-1" id="btnConfirmBooking">Xác Nhận Đặt Sân</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const apiBase = '<?= base_url('api') ?>';
    let selectedSlots = [];   // chronological, contiguous array of {start, end, price, el}
    let selectedCourtId = null;
    let selectedCourtName = null;
    let currentDate = null;
    let lockToken = null;
    let lockExpiresAt = null;
    let countdownTimer = null;
    let lastSummary = null;

    function loadAvailability() {
        currentDate = $('#bookingDate').val();
        const courtId = $('#courtSelect').val();
        $('#availabilityContainer').html('<p class="text-muted">Đang tải tình trạng còn trống...</p>');
        resetSelection();

        $.getJSON(apiBase + '/availability', { date: currentDate, court_id: courtId }, function (res) {
            renderAvailability(res.courts);
        }).fail(function () {
            $('#availabilityContainer').html('<p class="text-danger">Không thể tải tình trạng còn trống. Vui lòng thử lại.</p>');
        });
    }

    function renderAvailability(courts) {
        if (!courts.length) {
            $('#availabilityContainer').html('<p class="text-muted">Không có sân nào khả dụng.</p>');
            return;
        }

        let html = '';
        courts.forEach(function (court) {
            html += `<div class="card p-3 mb-3">
                <h6 class="mb-2">${court.court_name}</h6>
                <div class="slot-grid" data-court-id="${court.court_id}" data-court-name="${court.court_name}">`;
            court.slots.forEach(function (slot) {
                const priceLabel = slot.price !== null ? Number(slot.price).toLocaleString() : '';
                html += `<div class="slot-btn ${slot.status}" data-start="${slot.start_time}" data-end="${slot.end_time}" data-price="${slot.price ?? ''}">
                    ${slot.start_time}
                    <span class="price">${priceLabel}</span>
                </div>`;
            });
            html += `</div></div>`;
        });
        $('#availabilityContainer').html(html);

        $('.slot-btn.available').on('click', function () {
            toggleSlot($(this));
        });
    }

    /**
     * Adds/removes a clicked slot to the current contiguous selection.
     * Clicking a slot adjacent to the current selection extends it (either
     * end); clicking the first/last selected slot again shrinks it; clicking
     * a non-adjacent slot (or a slot on a different court) starts a new
     * selection. This keeps the selection always one continuous time range.
     */
    function toggleSlot($el) {
        const grid = $el.closest('.slot-grid');
        const courtId = grid.data('court-id');
        const courtName = grid.data('court-name');
        const start = $el.data('start');
        const end = $el.data('end');
        const price = $el.data('price');

        if (selectedCourtId !== null && selectedCourtId !== courtId) {
            selectedSlots = [];
        }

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

        selectedCourtId = selectedSlots.length ? courtId : null;
        selectedCourtName = courtName;
        renderSelectionUI();
    }

    function resetSelection() {
        selectedSlots = [];
        selectedCourtId = null;
        renderSelectionUI();
    }

    function renderSelectionUI() {
        $('.slot-btn.selected').removeClass('selected');
        selectedSlots.forEach(s => s.el.addClass('selected'));

        if (selectedSlots.length === 0) {
            $('#selectionBar').addClass('d-none');
            return;
        }

        const first = selectedSlots[0];
        const last = selectedSlots[selectedSlots.length - 1];
        const totalHours = selectedSlots.reduce((sum, s) => sum + minutesBetween(s.start, s.end) / 60, 0);
        const totalPrice = selectedSlots.reduce((sum, s) => sum + (Number(s.price) || 0) * (minutesBetween(s.start, s.end) / 60), 0);

        $('#selectionCourtName').text(selectedCourtName);
        $('#selectionRange').text(`${first.start} - ${last.end} · ${selectedSlots.length} khung giờ · ${totalHours}h`);
        $('#selectionTotal').text(Math.round(totalPrice).toLocaleString());
        $('#selectionBar').removeClass('d-none');
    }

    function minutesBetween(start, end) {
        const [sh, sm] = start.split(':').map(Number);
        const [eh, em] = end.split(':').map(Number);
        return (eh * 60 + em) - (sh * 60 + sm);
    }

    function currentSelectionRange() {
        return {
            courtId: selectedCourtId,
            courtName: selectedCourtName,
            date: currentDate,
            start: selectedSlots[0].start,
            end: selectedSlots[selectedSlots.length - 1].end,
        };
    }

    $('#btnContinueSelection').on('click', function () {
        if (!selectedSlots.length) return;
        holdSelection();
    });

    function holdSelection() {
        const range = currentSelectionRange();

        // Ask for phone lazily to hold (temporary phone placeholder not required by API,
        // so we hold anonymously first using a blank phone, finalized at confirm time).
        $.post(apiBase + '/booking/hold', JSON.stringify({
            court_id: range.courtId,
            booking_date: range.date,
            start_time: range.start,
            end_time: range.end,
            phone: 'pending',
        }), null, 'json').done(function (res) {
            lockToken = res.lock_token;
            lockExpiresAt = new Date(res.expires_at.replace(' ', 'T'));
            startCountdown();
            showStep2();
        }).fail(function (xhr) {
            pbToast(xhr.responseJSON?.message || 'Không thể giữ khung giờ này.', 'danger');
            loadAvailability();
        });
    }

    function startCountdown() {
        clearInterval(countdownTimer);
        countdownTimer = setInterval(function () {
            const diff = Math.max(0, Math.floor((lockExpiresAt - new Date()) / 1000));
            const m = Math.floor(diff / 60), s = diff % 60;
            $('#countdownBadge').text(m + ':' + String(s).padStart(2, '0'));
            if (diff <= 0) {
                clearInterval(countdownTimer);
                pbToast('Thời gian giữ chỗ đã hết hạn. Vui lòng chọn lại khung giờ.', 'danger');
                releaseLockAndReset();
            }
        }, 1000);
    }

    function releaseLockAndReset() {
        if (lockToken) {
            navigator.sendBeacon?.(apiBase + '/booking/release', JSON.stringify({ lock_token: lockToken }));
        }
        lockToken = null;
        showStep1();
        loadAvailability();
    }

    function selectionSummary() {
        const range = currentSelectionRange();
        const totalHours = selectedSlots.reduce((sum, s) => sum + minutesBetween(s.start, s.end) / 60, 0);
        const totalPrice = selectedSlots.reduce((sum, s) => sum + (Number(s.price) || 0) * (minutesBetween(s.start, s.end) / 60), 0);

        return { ...range, hours: totalHours, estTotal: totalPrice };
    }

    function showStep1() {
        $('#step1').removeClass('d-none'); $('#step2').addClass('d-none'); $('#step3').addClass('d-none');
        $('.booking-steps .step').removeClass('active').eq(0).addClass('active');
    }
    function showStep2() {
        $('#step1').addClass('d-none'); $('#step2').removeClass('d-none'); $('#step3').addClass('d-none');
        $('.booking-steps .step').removeClass('active').eq(1).addClass('active');
        $('#summaryBox').html(summaryHtml());
    }
    function showStep3() {
        $('#step1').addClass('d-none'); $('#step2').addClass('d-none'); $('#step3').removeClass('d-none');
        $('.booking-steps .step').removeClass('active').eq(2).addClass('active');
    }

    function summaryHtml() {
        const s = selectionSummary();
        return `<table class="table table-sm mb-0">
            <tr><th>Sân</th><td>${s.courtName}</td></tr>
            <tr><th>Ngày</th><td>${s.date}</td></tr>
            <tr><th>Giờ</th><td>${s.start} - ${s.end} (${s.hours}h)</td></tr>
            <tr><th>Tổng Dự Kiến</th><td>${Number(s.estTotal).toLocaleString()}</td></tr>
        </table>`;
    }

    $('#bookingDate, #courtSelect').on('change', loadAvailability);

    $('#btnBackToStep1').on('click', function () {
        releaseLockAndReset();
    });

    $('#customerForm').on('submit', function (e) {
        e.preventDefault();
        lastSummary = {
            name: $('#custName').val().trim(),
            phone: $('#custPhone').val().trim(),
            email: $('#custEmail').val().trim(),
            notes: $('#custNotes').val().trim(),
            coupon: $('#couponCode').val().trim(),
        };

        $('#reviewBox').html(summaryHtml() + `<table class="table table-sm mb-0">
            <tr><th>Họ Tên</th><td>${lastSummary.name}</td></tr>
            <tr><th>Số Điện Thoại</th><td>${lastSummary.phone}</td></tr>
            <tr><th>Email</th><td>${lastSummary.email || '-'}</td></tr>
        </table>`);
        showStep3();
    });

    $('#btnBackToStep2').on('click', showStep2);

    $('#btnConfirmBooking').on('click', function () {
        $(this).prop('disabled', true).text('Đang xác nhận...');
        $('#confirmErrors').addClass('d-none').empty();

        const range = currentSelectionRange();

        $.ajax({
            url: apiBase + '/booking',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                court_id: range.courtId,
                booking_date: range.date,
                start_time: range.start,
                end_time: range.end,
                name: lastSummary.name,
                phone: lastSummary.phone,
                email: lastSummary.email || null,
                notes: lastSummary.notes || null,
                coupon_code: lastSummary.coupon || null,
                lock_token: lockToken,
            }),
        }).done(function (res) {
            clearInterval(countdownTimer);
            window.location.href = '<?= base_url('booking/success') ?>/' + res.booking.booking_no + '?phone=' + encodeURIComponent(lastSummary.phone);
        }).fail(function (xhr) {
            const res = xhr.responseJSON;
            $('#confirmErrors').removeClass('d-none').text(res?.message || 'Không thể xác nhận đặt sân.');
            $('#btnConfirmBooking').prop('disabled', false).text('Xác Nhận Đặt Sân');
        });
    });

    loadAvailability();
})();
</script>
<?= $this->endSection() ?>
