<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #222; }
    h1 { font-size: 18px; margin-bottom: 0; color: #157a45; }
    .subtitle { color: #666; margin-top: 2px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    th, td { border: 1px solid #ddd; padding: 5px 7px; text-align: left; }
    th { background: #f2f6f4; }
    .summary { display: table; width: 100%; margin-bottom: 16px; }
    .summary-item { display: table-cell; width: 25%; padding: 8px; border: 1px solid #ddd; }
    .summary-label { color: #666; font-size: 9px; text-transform: uppercase; }
    .summary-value { font-size: 15px; font-weight: bold; color: #157a45; }
</style>
</head>
<body>
    <h1>Đặt Sân Pickleball - Báo Cáo</h1>
    <p class="subtitle">Giai đoạn: <?= esc($from) ?> đến <?= esc($to) ?> &middot; Tạo lúc <?= date('Y-m-d H:i') ?></p>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Tổng Doanh Thu</div>
            <div class="summary-value"><?= format_money(array_sum(array_column($report['revenue'], 'revenue'))) ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Tổng Số Đặt Sân</div>
            <div class="summary-value"><?= array_sum(array_column($report['revenue'], 'bookings_count')) ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Tỷ Lệ Hủy</div>
            <div class="summary-value"><?= $report['cancellation']['cancellation_rate'] ?>%</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Đã Hủy</div>
            <div class="summary-value"><?= $report['cancellation']['cancelled_count'] ?></div>
        </div>
    </div>

    <h3>Mức Độ Sử Dụng Sân</h3>
    <table>
        <thead><tr><th>Sân</th><th>Lượt Đặt</th><th>Số Giờ Đã Đặt</th><th>Doanh Thu</th></tr></thead>
        <tbody>
        <?php foreach ($report['court_utilization'] as $c): ?>
            <tr><td><?= esc($c['name']) ?></td><td><?= (int) $c['bookings_count'] ?></td><td><?= $c['hours_booked'] ?></td><td><?= format_money($c['revenue']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Khách Hàng Hàng Đầu</h3>
    <table>
        <thead><tr><th>Khách Hàng</th><th>Số Điện Thoại</th><th>Lượt Đặt</th><th>Tổng Chi Tiêu</th></tr></thead>
        <tbody>
        <?php foreach ($report['top_customers'] as $c): ?>
            <tr><td><?= esc($c['name']) ?></td><td><?= esc($c['phone']) ?></td><td><?= (int) $c['bookings_count'] ?></td><td><?= format_money($c['total_spent']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Chi Tiết Đặt Sân</h3>
    <table>
        <thead><tr><th>Mã Đặt Sân</th><th>Khách Hàng</th><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Tổng Tiền</th><th>Trạng Thái</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= esc($r['booking_no']) ?></td>
                <td><?= esc($r['customer_name']) ?></td>
                <td><?= esc($r['court_name']) ?></td>
                <td><?= esc($r['booking_date']) ?></td>
                <td><?= substr($r['start_time'],0,5) ?>-<?= substr($r['end_time'],0,5) ?></td>
                <td><?= format_money($r['total']) ?></td>
                <td><?= booking_status_label($r['status']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
