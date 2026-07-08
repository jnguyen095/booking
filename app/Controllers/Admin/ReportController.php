<?php

namespace App\Controllers\Admin;

use App\Services\ReportService;

/**
 * Module 14 - Reports.
 */
class ReportController extends AdminBaseController
{
    protected ReportService $reports;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->reports = new ReportService();
    }

    protected function range(): array
    {
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to   = $this->request->getGet('to') ?: date('Y-m-d');

        return [$from, $to];
    }

    public function index()
    {
        [$from, $to] = $this->range();
        $groupBy = $this->request->getGet('group_by') ?: 'day';

        return view('admin/reports/index', [
            'title'  => 'Báo Cáo',
            'report' => $this->reports->build($from, $to, $groupBy),
            'from'   => $from,
            'to'     => $to,
            'groupBy' => $groupBy,
        ]);
    }

    public function exportCsv()
    {
        [$from, $to] = $this->range();
        $csv = $this->reports->toCsv($from, $to);

        $this->log('export_report_csv', 'reports', "Exported CSV report {$from} to {$to}");

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="bookings_' . $from . '_to_' . $to . '.csv"')
            ->setBody($csv);
    }

    public function exportPdf()
    {
        [$from, $to] = $this->range();
        $pdf = $this->reports->toPdf($from, $to);

        $this->log('export_report_pdf', 'reports', "Exported PDF report {$from} to {$to}");

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="report_' . $from . '_to_' . $to . '.pdf"')
            ->setBody($pdf);
    }
}
