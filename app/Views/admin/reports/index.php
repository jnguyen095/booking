<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3 mb-3">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Từ Ngày</label>
            <input type="date" name="from" class="form-control form-control-sm" value="<?= esc($from) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Đến Ngày</label>
            <input type="date" name="to" class="form-control form-control-sm" value="<?= esc($to) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Nhóm Theo</label>
            <select name="group_by" class="form-select form-select-sm">
                <?php foreach (['day' => 'Ngày', 'week' => 'Tuần', 'month' => 'Tháng', 'year' => 'Năm'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $groupBy === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm" type="submit">Áp Dụng</button>
            <a class="btn btn-outline-success btn-sm" href="<?= base_url('admin/reports/export/csv?from=' . $from . '&to=' . $to) ?>"><i class="bi bi-file-earmark-spreadsheet"></i> CSV/Excel</a>
            <a class="btn btn-outline-danger btn-sm" href="<?= base_url('admin/reports/export/pdf?from=' . $from . '&to=' . $to) ?>"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card bg-green">
            <div class="stat-label">Tổng Doanh Thu</div>
            <div class="stat-value"><?= format_money(array_sum(array_column($report['revenue'], 'revenue'))) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-blue">
            <div class="stat-label">Tổng Số Đặt Sân</div>
            <div class="stat-value"><?= array_sum(array_column($report['revenue'], 'bookings_count')) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-orange">
            <div class="stat-label">Tỷ Lệ Hủy</div>
            <div class="stat-value"><?= $report['cancellation']['cancellation_rate'] ?>%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-navy">
            <div class="stat-label">Đặt Sân Đã Hủy</div>
            <div class="stat-value"><?= $report['cancellation']['cancelled_count'] ?></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3 mb-3">
            <h6>Doanh Thu Theo Kỳ</h6>
            <canvas id="revenueChart" height="220"></canvas>
        </div>
        <div class="card p-3">
            <h6>Mức Độ Sử Dụng Sân</h6>
            <table class="table table-sm">
                <thead><tr><th>Sân</th><th>Lượt Đặt</th><th>Số Giờ Đã Đặt</th><th>Doanh Thu</th></tr></thead>
                <tbody>
                <?php foreach ($report['court_utilization'] as $c): ?>
                    <tr><td><?= esc($c['name']) ?></td><td><?= (int) $c['bookings_count'] ?></td><td><?= $c['hours_booked'] ?></td><td><?= format_money($c['revenue']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3 mb-3">
            <h6>Khách Hàng Hàng Đầu</h6>
            <table class="table table-sm">
                <thead><tr><th>Khách Hàng</th><th>Lượt Đặt</th><th>Chi Tiêu</th></tr></thead>
                <tbody>
                <?php foreach ($report['top_customers'] as $c): ?>
                    <tr><td><?= esc($c['name']) ?><br><span class="text-muted small"><?= esc($c['phone']) ?></span></td><td><?= (int) $c['bookings_count'] ?></td><td><?= format_money($c['total_spent']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (empty($report['top_customers'])): ?>
                    <tr><td colspan="3" class="text-muted text-center">Không có dữ liệu.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card p-3 mb-3">
            <h6>Thống Kê Đặt Sân</h6>
            <table class="table table-sm">
                <?php foreach ($report['booking_statistics'] as $s): ?>
                    <tr><td><?= booking_status_label($s['status']) ?></td><td><?= (int) $s['total'] ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="card p-3">
            <h6>Giờ Cao Điểm</h6>
            <canvas id="peakHoursChart" height="180"></canvas>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const revenueData = <?= json_encode($report['revenue']) ?>;
const peakHoursData = <?= json_encode($report['peak_hours']) ?>;

new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: { labels: revenueData.map(r => r.period), datasets: [{ label: 'Doanh thu', data: revenueData.map(r => r.revenue), backgroundColor: '#1e9e5a' }] },
    options: { plugins: { legend: { display: false } } },
});

new Chart(document.getElementById('peakHoursChart'), {
    type: 'bar',
    data: { labels: peakHoursData.map(r => r.hour + ':00'), datasets: [{ label: 'Lượt đặt sân', data: peakHoursData.map(r => r.total), backgroundColor: '#0d6efd' }] },
    options: { plugins: { legend: { display: false } } },
});
</script>
<?= $this->endSection() ?>
