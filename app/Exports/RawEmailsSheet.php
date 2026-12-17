<?php

namespace App\Exports;

use App\Models\Token;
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
    protected $rowNumber = 0;

    public function __construct($scenario, $createdAt)
    {
        $this->scenario = $scenario;
        $this->createdAt = $createdAt;
    }

    public function query()
    {
        return Token::query()
            ->with(['userDetails' => function ($q) {
                $q->orderBy('created_at');
            }])
            ->where('scenario', $this->scenario)
            ->where('created_at', $this->createdAt)
            ->orderBy('id');
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function headings(): array
    {
        return ['#', 'Email', 'Employee No', 'Employee Name', 'Position', 'Division', 'Department', 'Section', 'IP Address', 'Date', 'Time'];
    }

    public function map($row): array
    {
        // First click (if any) provides IP address, date and time
        $click = $row->userDetails->first();

        return [
            ++$this->rowNumber,
            $row->recipient_email,
            $row->employee_number,
            $row->employee_name,
            $row->position,
            $row->division,
            $row->department,
            $row->section,
            $click ? $click->ip_address : '',
            $click && $click->created_at ? $click->created_at->format('Y-m-d') : '',
            $click && $click->created_at ? $click->created_at->format('H:i:s A') : '',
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
                foreach (['A' => 5, 'B' => 25, 'C' => 14, 'D' => 28, 'E' => 25, 'F' => 22, 'G' => 25, 'H' => 25, 'I' => 16, 'J' => 12, 'K' => 12] as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

                $sheet->setCellValue('A1', 'Phishing Simulation - Result');
                $sheet->setCellValue('A2', 'as of ' . now()->format('F d, Y'));
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A2')->getFont()->setItalic(true);

                $sheet->setCellValue('A4', 'Scenario:');
                $sheet->setCellValue('C4', $this->scenario);
                $sheet->setCellValue('A5', 'Email Notif. Date & Time:');
                $sheet->setCellValue('C5', $this->createdAt);
                $sheet->getStyle('A4:A5')->getFont()->setBold(true);
                $sheet->getStyle('C4:C5')->getAlignment()->setHorizontal('left');

                $header = $sheet->getStyle('A7:K7');
                $header->getFont()->setBold(true);
                $header->getAlignment()->setHorizontal('center');
                $header->getFill()->setFillType('solid')->getStartColor()->setRGB('FFFF00');

                $sheet->getStyle('A8:A' . $lastRow)->getAlignment()
                    ->setHorizontal('center')
                    ->setVertical('center');

                // Light red highlight for rows with an IP address (clicked)
                for ($row = 8; $row <= $lastRow; $row++) {
                    if (trim((string) $sheet->getCell('I' . $row)->getValue()) !== '') {
                        $sheet->getStyle("A{$row}:K{$row}")->getFill()
                            ->setFillType('solid')->getStartColor()->setRGB('FFC7CE');
                    }
                }

                $sheet->getStyle('A7:K' . $lastRow)
                    ->applyFromArray(['borders' => ['allBorders' => ['borderStyle' => 'thin']]]);
            },
        ];
    }
}