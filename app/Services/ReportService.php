<?php

namespace App\Services;

use App\Repositories\ReportRepository;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Module 14 - Reports. Revenue, booking statistics, court utilization,
 * top customers, peak hours, cancellation rate, with CSV/Excel/PDF export.
 */
class ReportService
{
    protected ReportRepository $repository;

    public function __construct()
    {
        $this->repository = new ReportRepository();
    }

    public function build(string $from, string $to, string $groupBy = 'day'): array
    {
        return [
            'from'              => $from,
            'to'                => $to,
            'revenue'           => $this->repository->revenueBetween($from, $to, $groupBy),
            'booking_statistics' => $this->repository->bookingStatistics($from, $to),
            'court_utilization' => $this->repository->courtUtilization($from, $to),
            'top_customers'     => $this->repository->topCustomers($from, $to),
            'peak_hours'        => $this->repository->peakHours($from, $to),
            'cancellation'      => $this->repository->cancellationRate($from, $to),
        ];
    }

    /**
     * Returns raw CSV content. Also used for the "Excel" export option since
     * Excel opens CSV files natively without requiring the zip/gd PHP
     * extensions needed for a true .xlsx binary (see README for details).
     */
    public function toCsv(string $from, string $to): string
    {
        $rows = $this->repository->bookingsForExport($from, $to);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Mã Đặt Sân', 'Khách Hàng', 'Số Điện Thoại', 'Sân', 'Ngày', 'Bắt Đầu', 'Kết Thúc', 'Thời Lượng (giờ)', 'Tổng Tiền', 'Trạng Thái', 'Ngày Tạo']);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['booking_no'], $row['customer_name'], $row['customer_phone'], $row['court_name'],
                $row['booking_date'], $row['start_time'], $row['end_time'], $row['duration'],
                $row['total'], booking_status_label($row['status']), $row['created_at'],
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        // UTF-8 BOM so Excel correctly detects the encoding and renders
        // Vietnamese diacritics instead of garbled characters.
        return "\xEF\xBB\xBF" . $csv;
    }

    public function toPdf(string $from, string $to): string
    {
        $report = $this->build($from, $to);
        $rows   = $this->repository->bookingsForExport($from, $to);

        $html = view('admin/reports/pdf', ['report' => $report, 'rows' => $rows, 'from' => $from, 'to' => $to]);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        // DejaVu Sans (bundled with dompdf) is used instead of Helvetica because
        // the base PDF fonts don't support Vietnamese diacritics.
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }
}
