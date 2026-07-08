<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-green">
            <div class="stat-label"><i class="bi bi-calendar-check"></i> Đặt Sân Hôm Nay</div>
            <div class="stat-value"><?= (int) $summary['today_bookings'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-blue">
            <div class="stat-label"><i class="bi bi-cash-coin"></i> Doanh Thu Hôm Nay</div>
            <div class="stat-value"><?= format_money($summary['today_revenue']) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-navy">
            <div class="stat-label"><i class="bi bi-graph-up"></i> Doanh Thu Tháng Này</div>
            <div class="stat-value"><?= format_money($summary['monthly_revenue']) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-orange">
            <div class="stat-label"><i class="bi bi-journal-check"></i> Tổng Số Đặt Sân</div>
            <div class="stat-value"><?= (int) $summary['total_bookings'] ?></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Tổng Số Sân</div>
            <div class="fs-4 fw-bold"><?= (int) $summary['total_courts'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Sân Đang Hoạt Động</div>
            <div class="fs-4 fw-bold text-success"><?= (int) $summary['available_courts'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Đang Được Sử Dụng</div>
            <div class="fs-4 fw-bold text-danger"><?= (int) $summary['occupied_courts'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Giờ Cao Điểm</div>
            <div class="fs-4 fw-bold">
                <?= isset($summary['peak_hours'][0]) ? sprintf('%02d:00', $summary['peak_hours'][0]['hour']) : '-' ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Doanh Thu Theo Ngày (14 ngày qua)</h6>
            <canvas id="dailyRevenueChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Doanh Thu Theo Tháng (12 tháng qua)</h6>
            <canvas id="monthlyRevenueChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Mức Độ Sử Dụng Sân</h6>
            <canvas id="courtUtilizationChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6>Xu Hướng Đặt Sân (30 ngày qua)</h6>
            <canvas id="bookingTrendChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3">
            <h6>Đặt Sân Sắp Tới</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Mã Đặt Sân</th><th>Khách Hàng</th><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Trạng Thái</th></tr></thead>
                    <tbody>
                    <?php foreach ($summary['upcoming_bookings'] as $b): ?>
                        <tr>
                            <td><?= esc($b['booking_no']) ?></td>
                            <td><?= esc($b['customer_name']) ?><br><span class="text-muted small"><?= esc($b['customer_phone']) ?></span></td>
                            <td><?= esc($b['court_name']) ?></td>
                            <td><?= format_date($b['booking_date']) ?></td>
                            <td><?= format_time($b['start_time']) ?> - <?= format_time($b['end_time']) ?></td>
                            <td><?= booking_status_badge($b['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($summary['upcoming_bookings'])): ?>
                        <tr><td colspan="6" class="text-center text-muted">Không có đặt sân sắp tới.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3">
            <h6>Sân Được Ưa Chuộng</h6>
            <ul class="list-group list-group-flush">
                <?php foreach ($summary['popular_courts'] as $c): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= esc($c['name']) ?></span>
                        <span class="badge bg-primary rounded-pill"><?= (int) $c['total_bookings'] ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($summary['popular_courts'])): ?>
                    <li class="list-group-item text-muted">Chưa có dữ liệu.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
$(function () {
    $.getJSON('<?= base_url('admin/dashboard/charts') ?>', function (data) {
        new Chart($('#dailyRevenueChart'), {
            type: 'line',
            data: {
                labels: data.daily_revenue.map(r => r.booking_date),
                datasets: [{ label: 'Doanh thu', data: data.daily_revenue.map(r => r.revenue), borderColor: '#1e9e5a', backgroundColor: 'rgba(30,158,90,.15)', fill: true, tension: .3 }]
            },
            options: { plugins: { legend: { display: false } } }
        });

        new Chart($('#monthlyRevenueChart'), {
            type: 'bar',
            data: {
                labels: data.monthly_revenue.map(r => r.month),
                datasets: [{ label: 'Doanh thu', data: data.monthly_revenue.map(r => r.revenue), backgroundColor: '#0d6efd' }]
            },
            options: { plugins: { legend: { display: false } } }
        });

        new Chart($('#courtUtilizationChart'), {
            type: 'doughnut',
            data: {
                labels: data.court_utilization.map(r => r.name),
                datasets: [{ data: data.court_utilization.map(r => r.bookings_count), backgroundColor: ['#1e9e5a','#0d6efd','#fd7e14','#6f42c1','#d63384','#20c997','#6c757d'] }]
            }
        });

        new Chart($('#bookingTrendChart'), {
            type: 'line',
            data: {
                labels: data.booking_trend.map(r => r.booking_date),
                datasets: [{ label: 'Lượt đặt sân', data: data.booking_trend.map(r => r.total), borderColor: '#fd7e14', backgroundColor: 'rgba(253,126,20,.15)', fill: true, tension: .3 }]
            },
            options: { plugins: { legend: { display: false } } }
        });
    });
});
</script>
<?= $this->endSection() ?>
