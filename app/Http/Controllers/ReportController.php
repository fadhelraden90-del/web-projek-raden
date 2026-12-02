<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $report = $this->build($request);

        return view('reports.index', $report);
    }

    public function print(Request $request): View
    {
        $report = $this->build($request);

        return view('reports.print', $report);
    }

    public function pdf(Request $request)
    {
        $report = $this->build($request);

        return Pdf::loadView('reports.pdf', $report)
            ->setPaper('a4', 'landscape')
            ->download('laporan-kunjungan-'.$report['start']->format('Ymd').'-'.$report['end']->format('Ymd').'.pdf');
    }

    public function excel(Request $request): StreamedResponse
    {
        $report = $this->build($request);
        $visits = $report['visits'];

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kunjungan');

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'LAPORAN KUNJUNGAN TAMU');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', $report['label']);
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = ['No', 'Tanggal', 'Nama Tamu', 'Instansi', 'Telepon', 'Pegawai yang Dikunjungi', 'Keperluan', 'Jumlah', 'Jam Datang', 'Jam Pulang', 'Status'];
        $sheet->fromArray($headers, null, 'A4');
        $sheet->getStyle('A4:K4')->getFont()->setBold(true);
        $sheet->getStyle('A4:K4')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('1D4ED8');
        $sheet->getStyle('A4:K4')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A4:K4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row = 5;
        foreach ($visits as $index => $visit) {
            $sheet->fromArray([
                $index + 1,
                $visit->visit_date->format('d/m/Y'),
                $visit->guest->name,
                $visit->guest->institution?->name ?? '-',
                $visit->guest->phone ?? '-',
                $visit->recipient_name ?: $visit->employee?->name ?? '-',
                $visit->purpose,
                $visit->visitor_count,
                $visit->checkInLabel(),
                $visit->checkOutLabel(),
                $visit->statusLabel(),
            ], null, 'A'.$row);
            $row++;
        }

        $lastRow = max($row - 1, 4);
        $sheet->getStyle("A4:K{$lastRow}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB('CBD5E1');

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setCellValue('A'.($row + 1), 'Total kunjungan: '.$report['summary']['total']);
        $sheet->setCellValue('A'.($row + 2), 'Total pengunjung: '.$report['summary']['visitors']);
        $sheet->getStyle('A'.($row + 1).':A'.($row + 2))->getFont()->setBold(true);

        $filename = 'laporan-kunjungan-'.$report['start']->format('Ymd').'-'.$report['end']->format('Ymd').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function build(Request $request): array
    {
        [$start, $end, $period] = $this->resolvePeriod($request);

        $visits = Visit::with(['guest.institution', 'employee'])
            ->whereBetween('visit_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('visit_date')
            ->orderBy('check_in')
            ->get();

        $summary = [
            'total' => $visits->count(),
            'visitors' => $visits->sum('visitor_count'),
            'completed' => $visits->where('status', Visit::STATUS_SELESAI)->count(),
            'visiting' => $visits->where('status', Visit::STATUS_BERKUNJUNG)->count(),
        ];

        $periodeLabels = [
            'harian' => 'Laporan Harian',
            'mingguan' => 'Laporan Mingguan',
            'bulanan' => 'Laporan Bulanan',
            'rentang' => 'Laporan Rentang Tanggal',
        ];

        return [
            'visits' => $visits,
            'summary' => $summary,
            'start' => $start,
            'end' => $end,
            'period' => $period,
            'label' => ($periodeLabels[$period] ?? 'Laporan').' — '.$start->isoFormat('D MMMM Y').' s/d '.$end->isoFormat('D MMMM Y'),
            'periodLabel' => $periodeLabels[$period] ?? 'Laporan',
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    private function resolvePeriod(Request $request): array
    {
        $period = $request->input('period', 'harian');
        $period = in_array($period, ['harian', 'mingguan', 'bulanan', 'rentang'], true) ? $period : 'harian';

        $date = $this->parseDate($request->input('date')) ?? Carbon::today();

        return match ($period) {
            'mingguan' => [
                $date->copy()->startOfWeek(Carbon::MONDAY),
                $date->copy()->endOfWeek(Carbon::SUNDAY),
                $period,
            ],
            'bulanan' => [
                ($this->parseMonth($request->input('month')) ?? Carbon::today())->copy()->startOfMonth(),
                ($this->parseMonth($request->input('month')) ?? Carbon::today())->copy()->endOfMonth(),
                $period,
            ],
            'rentang' => (function () use ($request, $period) {
                $from = $this->parseDate($request->input('date_from')) ?? Carbon::today()->startOfMonth();
                $to = $this->parseDate($request->input('date_to')) ?? Carbon::today();

                if ($from->greaterThan($to)) {
                    [$from, $to] = [$to, $from];
                }

                return [$from->startOfDay(), $to->endOfDay(), $period];
            })(),
            default => [$date->copy()->startOfDay(), $date->copy()->endOfDay(), $period],
        };
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
        } catch (\Throwable) {
            return null;
        }
    }

    private function parseMonth(?string $value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m', $value)->startOfMonth();
        } catch (\Throwable) {
            return null;
        }
    }
}
