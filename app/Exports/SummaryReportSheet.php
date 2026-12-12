<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SummaryReportSheet implements FromArray, WithCustomStartCell, WithTitle, WithEvents
{
    protected $scenario;
    protected $createdAt;

    public function __construct($scenario, $createdAt)
    {
        $this->scenario = $scenario;
        $this->createdAt = $createdAt;
    }

    public function array(): array
    {
        $campaigns = DB::table('campaign_tokens as ct')
            ->leftJoin('user_details as ud', 'ud.campaign_token_id', '=', 'ct.id')
            ->select(
                'ct.scenario',
                'ct.created_at',
                DB::raw('COUNT(DISTINCT ct.id) as recipients'),
                DB::raw('COUNT(DISTINCT ud.campaign_token_id) as clicked')
            )
            ->where('ct.scenario', $this->scenario)
            ->where('ct.created_at', $this->createdAt)
            ->groupBy('ct.scenario', 'ct.created_at')
            ->orderBy('ct.scenario')
            ->orderBy('ct.created_at')
            ->get();

        $rows = [];
        $r = 6;

        foreach ($campaigns as $campaign) {
            $recipients = (int) $campaign->recipients;
            $clicked = (int) $campaign->clicked;

            $rows[] = [
                $campaign->scenario,
                $campaign->created_at
                    ? Date::dateTimeToExcel(Carbon::parse($campaign->created_at))
                    : '',
                $recipients,
                "=C$r-E$r-G$r-I$r",
                $clicked,
                "=IF(C$r>0,E$r/C$r,0)",
                '',                 // No Response count (manual)
                "=IF(C$r>0,N(G$r)/C$r,0)",
                '',                 // Reported to ISS count (manual)
                "=IF(C$r>0,N(I$r)/C$r,0)",
                "=F$r+H$r+J$r",
            ];
            $r++;
        }

        return $rows;
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function title(): string
    {
        return 'Summary Report';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = max($sheet->getHighestRow(), 6);

                $sheet->setShowGridLines(false);
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

                $sheet->setCellValue('A1', 'Phishing Simulation - Summary of Result');
                $sheet->setCellValue('A2', 'as of ' . now()->format('F d, Y'));
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A2')->getFont()->setItalic(true);

                // Group headers (row 3)
                $sheet->setCellValue('E3', 'From System');
                $sheet->setCellValue('G3', 'Manual Input');
                $sheet->mergeCells('E3:F3');
                $sheet->mergeCells('G3:J3');

                // Sub group headers (row 4)
                $sheet->setCellValue('E4', 'Clicked');
                $sheet->setCellValue('G4', 'No Response');
                $sheet->setCellValue('I4', 'Reported to ISS');
                $sheet->mergeCells('E4:F4');
                $sheet->mergeCells('G4:H4');
                $sheet->mergeCells('I4:J4');
                $sheet->getStyle('G4:J4')->getFill()->setFillType('solid')->getStartColor()->setRGB('FFFF00');

                // Count / % headers (row 5)
                foreach (['E', 'G', 'I'] as $c) {
                    $sheet->setCellValue($c . '5', 'Count');
                }
                foreach (['F', 'H', 'J'] as $c) {
                    $sheet->setCellValue($c . '5', '%');
                }

                // Vertically merged headers (rows 4-5)
                $vertical = [
                    'A' => 'Scenario',
                    'B' => 'Email Notif Date & Time',
                    'C' => "Target Recipients",
                    'D' => "Remaining Recipients",
                    'K' => 'TOTAL',
                ];
                foreach ($vertical as $col => $label) {
                    $sheet->setCellValue($col . '4', $label);
                    $sheet->mergeCells($col . '4:' . $col . '5');
                }

                $sheet->getStyle('A3:K5')->getFont()->setBold(true);
                $sheet->getStyle('A3:K5')->getAlignment()
                    ->setHorizontal('center')
                    ->setVertical('center')
                    ->setWrapText(true);
                $sheet->getStyle('E3:J3')->getFont()->setBold(false)->setItalic(true);

                $border = ['borders' => ['allBorders' => ['borderStyle' => 'thin']]];
                $sheet->getStyle('A4:K' . $lastRow)->applyFromArray($border);
                $sheet->getStyle('E3:J3')->applyFromArray($border);

                // Data formats
                $sheet->getStyle('A6:K' . $lastRow)->getAlignment()->setHorizontal('center');
                $sheet->getStyle('B6:B' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode('yyyy-mm-dd hh:mm:ss');
                foreach (['F', 'H', 'J', 'K'] as $c) {
                    $sheet->getStyle($c . '6:' . $c . $lastRow)
                        ->getNumberFormat()
                        ->setFormatCode('0%');
                }
                $sheet->getStyle('K6:K' . $lastRow)->getFont()->setBold(true);

                // Filter (date, scenario, etc.) on the header row
                $sheet->setAutoFilter('A5:B' . $lastRow);

                // Column widths / row heights (match reference)
                foreach (['A' => 18, 'B' => 21, 'C' => 12, 'D' => 12, 'E' => 8, 'F' => 8, 'G' => 8, 'H' => 8, 'I' => 8, 'J' => 8, 'K' => 10] as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }
                $sheet->getRowDimension(4)->setRowHeight(18);
                $sheet->getRowDimension(5)->setRowHeight(18);
                $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal('left');
                $sheet->getStyle('A6:A' . $lastRow)->getAlignment()->setHorizontal('left');
            },
        ];
    }
}