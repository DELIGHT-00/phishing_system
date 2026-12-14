<?php

namespace App\Exports;

use App\Models\Email;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class RawEmailsSheet implements FromQuery, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, WithTitle
{
    protected $scenario;
    protected $createdAt;

    public function __construct($scenario, $createdAt)
    {
        $this->scenario = $scenario;
        $this->createdAt = $createdAt;
    }

    public function query()
    {
        return Email::query()
            ->with('campaignToken')
            ->whereHas('campaignToken', function ($q) {
                $q->where('scenario', $this->scenario)
                  ->where('created_at', $this->createdAt);
            })
            ->select('id', 'ip_address', 'created_at', 'campaign_token_id')
            ->orderBy('created_at');
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function headings(): array
    {
        return ['Email', 'Employee No', 'Employee Name', 'Position', 'Division', 'Department', 'Section', 'IP Address', 'Date', 'Time'];
    }

    public function map($row): array
    {
        $token = $row->campaignToken;

        return [
            $token ? $token->recipient_email : '',
            $token ? $token->employee_number : '',
            $token ? $token->employee_name : '',
            $token ? $token->position : '',
            $token ? $token->division : '',
            $token ? $token->department : '',
            $token ? $token->section : '',
            $row->ip_address,
            $row->created_at ? $row->created_at->format('Y-m-d') : '',
            $row->created_at ? $row->created_at->format('H:i:s') : '',
        ];
    }

    public function title(): string
    {
        return 'Raw Report';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = max($sheet->getHighestRow(), 7);

                $sheet->setShowGridLines(false);
                foreach (['A' => 35, 'B' => 14, 'C' => 28, 'D' => 25, 'E' => 22, 'F' => 25, 'G' => 22, 'H' => 16, 'I' => 12, 'J' => 12] as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

                $sheet->setCellValue('A1', 'Phishing Simulation - Result (Employees who clicked)');
                $sheet->setCellValue('A2', 'as of ' . now()->format('F d, Y'));
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A2')->getFont()->setItalic(true);

                $sheet->setCellValue('A4', 'Scenario:');
                $sheet->setCellValue('B4', $this->scenario);
                $sheet->setCellValue('A5', 'Email Notif. Date & Time:');
                $sheet->setCellValue('B5', $this->createdAt);
                $sheet->getStyle('A4:A5')->getFont()->setBold(true);
                $sheet->getStyle('B4:B5')->getAlignment()->setHorizontal('left');

                $header = $sheet->getStyle('A7:J7');
                $header->getFont()->setBold(true);
                $header->getAlignment()->setHorizontal('center');
                $header->getFill()->setFillType('solid')->getStartColor()->setRGB('FFFF00');

                $sheet->getStyle('A7:J' . $lastRow)
                    ->applyFromArray(['borders' => ['allBorders' => ['borderStyle' => 'thin']]]);
            },
        ];
    }
}
