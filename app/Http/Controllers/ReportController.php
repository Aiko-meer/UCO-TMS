<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Audit reports across every request form.
 *
 *   GET /reports?form=layout&status=completed&month=11&year=2026
 *   GET /reports/print?...   print-friendly page (save as PDF from the dialog)
 *   GET /reports/export?...  Excel workbook with the full list and a summary
 *
 * The form list is scoped to the logged-in role, and the month/year filter
 * uses the date each request was received (the child row's created_at).
 */
class ReportController extends Controller
{
    private const PER_PAGE = 25;

    private const HEADERS = [
        'No.',
        'Form Type',
        'Reference No.',
        'Requestor',
        'Email',
        'Department / Program',
        'Details',
        'Date Requested',
        'Date Needed / Target',
        'Status',
        'Handled By',
    ];

    public function __construct(private ReportService $reports)
    {
    }

    public function index(Request $request)
    {
        [$forms, $keys, $filters] = $this->resolve($request);
        $report = $this->reports->build($keys, $filters['status'], $filters['month'], $filters['year']);

        $page = LengthAwarePaginator::resolveCurrentPage('page');
        $rows = new LengthAwarePaginator(
            $report['rows']->forPage($page, self::PER_PAGE)->values(),
            $report['rows']->count(),
            self::PER_PAGE,
            $page,
            ['path' => route('reports.index'), 'query' => $request->query()]
        );

        return view('admin.reports.index', [
            'forms'        => $forms,
            'filters'      => $filters,
            'rows'         => $rows,
            'total'        => $report['rows']->count(),
            'statusTotals' => $report['status_totals'],
            'formTotals'   => $report['form_totals'],
            'statuses'     => ReportService::STATUSES,
            'periodLabel'  => $this->reports->periodLabel($filters['month'], $filters['year']),
            'formLabel'    => $this->formLabel($filters['form'], $forms),
            'yearOptions'  => $this->yearOptions(),
        ]);
    }

    public function printView(Request $request)
    {
        [$forms, $keys, $filters] = $this->resolve($request);
        $report = $this->reports->build($keys, $filters['status'], $filters['month'], $filters['year']);

        return view('admin.reports.print', [
            'rows'         => $report['rows'],
            'total'        => $report['rows']->count(),
            'statusTotals' => $report['status_totals'],
            'formTotals'   => $report['form_totals'],
            'forms'        => $forms,
            'filters'      => $filters,
            'statuses'     => ReportService::STATUSES,
            'periodLabel'  => $this->reports->periodLabel($filters['month'], $filters['year']),
            'formLabel'    => $this->formLabel($filters['form'], $forms),
            'statusLabel'  => $filters['status']
                ? (ReportService::STATUSES[$filters['status']]['label'] ?? 'All statuses')
                : 'All statuses',
        ]);
    }

    public function export(Request $request)
    {
        [$forms, $keys, $filters] = $this->resolve($request);
        $report = $this->reports->build($keys, $filters['status'], $filters['month'], $filters['year']);

        $spreadsheet = $this->buildSpreadsheet($report, $filters, $forms);

        $period = $this->reports->fileSuffix($filters['month'], $filters['year']);
        $form = $filters['form'] === 'all'
            ? 'All-Forms'
            : Str::studly($forms[$filters['form']]['label'] ?? 'Form');

        $fileName = "Audit_Report_{$form}_{$period}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /* ---------------------------------------------------------------------
     | Filters
     | ------------------------------------------------------------------- */

    /**
     * Validate the query string, scope the forms to the current role and pick
     * the form keys to include.
     *
     * @return array{0: array, 1: string[], 2: array}
     */
    private function resolve(Request $request): array
    {
        $forms = $this->reports->formsFor(auth()->user()->user_type);
        abort_if(empty($forms), 403, 'You do not have access to any reports.');

        $data = $request->validate([
            'form'   => ['nullable', 'string', 'max:30'],
            'status' => ['nullable', 'string', Rule::in(array_keys(ReportService::STATUSES))],
            'month'  => ['nullable', 'integer', 'between:1,12'],
            'year'   => ['nullable', 'integer', 'min:2000', 'max:2100'],
        ]);

        $form = $data['form'] ?? 'all';

        if ($form !== 'all' && ! array_key_exists($form, $forms)) {
            abort(403, 'You do not have access to that report.');
        }

        $filters = [
            'form'   => $form,
            'status' => $data['status'] ?? null,
            'month'  => isset($data['month']) ? (int) $data['month'] : null,
            'year'   => isset($data['year']) ? (int) $data['year'] : null,
        ];

        $keys = $form === 'all' ? array_keys($forms) : [$form];

        return [$forms, $keys, $filters];
    }

    private function formLabel(string $form, array $forms): string
    {
        return $form === 'all'
            ? 'All forms'
            : ($forms[$form]['label'] ?? 'All forms');
    }

    private function yearOptions(): array
    {
        $current = (int) now()->year;

        return range($current, $current - 5);
    }

    /* ---------------------------------------------------------------------
     | Excel workbook
     | ------------------------------------------------------------------- */

    private function buildSpreadsheet(array $report, array $filters, array $forms): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Audit Report');

        $headers = self::HEADERS;
        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $statusLabel = $filters['status']
            ? (ReportService::STATUSES[$filters['status']]['label'] ?? 'All')
            : 'All statuses';
        $period = $this->reports->periodLabel($filters['month'], $filters['year']);

        // ----- Title block -----
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->mergeCells("A3:{$lastCol}3");
        $sheet->mergeCells("A4:{$lastCol}4");
        $this->setText($sheet, 'A1', 'UNIVERSIDAD DE ZAMBOANGA');
        $this->setText($sheet, 'A2', 'University Communication Office — Request Audit Report');
        $this->setText($sheet, 'A3', 'Form: ' . $this->formLabel($filters['form'], $forms)
            . '   |   Status: ' . $statusLabel
            . '   |   Period: ' . $period);
        $this->setText($sheet, 'A4', 'Generated: ' . now()->format('M d, Y h:i A')
            . '   |   Generated by: ' . (auth()->user()->fullname ?: 'System')
            . '   |   Total records: ' . $report['rows']->count());

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);
        $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setRGB('2B5238');
        $sheet->getStyle('A3:A4')->getFont()->setSize(9)->getColor()->setRGB('6B8F71');
        $sheet->getStyle('A3:A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ----- Header row -----
        $headerRow = 6;
        foreach ($headers as $i => $label) {
            $this->setText($sheet, Coordinate::stringFromColumnIndex($i + 1) . $headerRow, $label);
        }
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2B5238']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);

        // ----- Data rows -----
        $r = $headerRow + 1;

        if ($report['rows']->isEmpty()) {
            $this->setText($sheet, "A{$r}", 'No requests match the selected filters.');
            $sheet->mergeCells("A{$r}:{$lastCol}{$r}");
            $sheet->getStyle("A{$r}")->getFont()->setItalic(true);
        }

        foreach ($report['rows'] as $i => $row) {
            $values = [
                $i + 1,
                $row['form'],
                $row['reference'],
                $row['requestor'],
                $row['email'],
                $row['unit'],
                $row['details'],
                $row['requested_at']?->format('M d, Y h:i A') ?? '',
                $row['needed_on'],
                $row['status'],
                $row['handled_by'],
            ];

            foreach ($values as $c => $value) {
                $this->setText($sheet, Coordinate::stringFromColumnIndex($c + 1) . $r, $value);
            }
            $r++;
        }

        $lastRow = max($r - 1, $headerRow);

        // ----- Formatting -----
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$lastRow}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('D9E2D6');
        $sheet->getStyle('A' . ($headerRow + 1) . ":{$lastCol}{$lastRow}")
            ->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $widths = [6, 16, 15, 26, 30, 24, 40, 20, 18, 14, 22];
        foreach ($widths as $i => $width) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i + 1))->setWidth($width);
        }

        $sheet->freezePane('A' . ($headerRow + 1));
        $sheet->setAutoFilter("A{$headerRow}:{$lastCol}{$lastRow}");
        $sheet->getPageSetup()->setOrientation('landscape');
        $sheet->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);

        $this->buildSummarySheet($spreadsheet, $report, $filters, $forms, $statusLabel, $period);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function buildSummarySheet(
        Spreadsheet $spreadsheet,
        array $report,
        array $filters,
        array $forms,
        string $statusLabel,
        string $period
    ): void {
        $summary = $spreadsheet->createSheet();
        $summary->setTitle('Summary');

        $this->setText($summary, 'A1', 'Audit Report Summary');
        $summary->mergeCells('A1:C1');
        $summary->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $summary->getStyle('A1')->getFont()->getColor()->setRGB('2B5238');

        $meta = [
            ['Total records', (string) $report['rows']->count()],
            ['Form', $this->formLabel($filters['form'], $forms)],
            ['Status', $statusLabel],
            ['Period', $period],
            ['Generated', now()->format('M d, Y h:i A')],
            ['Generated by', auth()->user()->fullname ?: 'System'],
        ];

        $row = 3;
        foreach ($meta as [$label, $value]) {
            $this->setText($summary, "A{$row}", $label);
            $this->setText($summary, "B{$row}", $value);
            $summary->getStyle("A{$row}")->getFont()->setBold(true);
            $summary->getStyle("A{$row}")->getFont()->getColor()->setRGB('6B8F71');
            $row++;
        }

        // ----- By status -----
        $row += 1;
        $this->setText($summary, "A{$row}", 'By status');
        $summary->getStyle("A{$row}")->getFont()->setBold(true)->setSize(11);
        $row++;

        $this->setText($summary, "A{$row}", 'Status');
        $this->setText($summary, "B{$row}", 'Count');
        $summary->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
        $summary->getStyle("A{$row}:B{$row}")->getBorders()->getBottom()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('2B5238');
        $row++;

        foreach (ReportService::STATUSES as $statusKey => $meta) {
            $this->setText($summary, "A{$row}", $meta['label']);
            $this->setText($summary, "B{$row}", (string) ($report['status_totals'][$statusKey] ?? 0));
            $row++;
        }

        // ----- By form -----
        $row += 1;
        $this->setText($summary, "A{$row}", 'By form');
        $summary->getStyle("A{$row}")->getFont()->setBold(true)->setSize(11);
        $row++;

        $this->setText($summary, "A{$row}", 'Form');
        $this->setText($summary, "B{$row}", 'Count');
        $summary->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
        $summary->getStyle("A{$row}:B{$row}")->getBorders()->getBottom()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('2B5238');
        $row++;

        foreach ($forms as $key => $form) {
            $this->setText($summary, "A{$row}", $form['label']);
            $this->setText($summary, "B{$row}", (string) ($report['form_totals'][$key] ?? 0));
            $row++;
        }

        $summary->getColumnDimension('A')->setWidth(26);
        $summary->getColumnDimension('B')->setWidth(36);
    }

    /**
     * Always write cells as plain text. Request data comes from public forms,
     * so a value like "=HYPERLINK(...)" must never be treated as a formula.
     */
    private function setText($sheet, string $cell, $value): void
    {
        if (is_int($value) || is_float($value)) {
            $sheet->setCellValue($cell, $value);

            return;
        }

        $sheet->setCellValueExplicit($cell, (string) ($value ?? ''), DataType::TYPE_STRING);
    }
}
