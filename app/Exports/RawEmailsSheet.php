<?php

namespace App\Exports;

use App\Models\Email;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class RawEmailsSheet implements FromQuery, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize, WithTitle
{
    public function query()
    {
        return Email::query()
            ->with('campaignToken')
            ->select('email', 'ip_address', 'created_at', 'campaign_token_id');
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return ['Scenario', 'Email', 'Employee No', 'Employee Name', 'Position', 'Division', 'Department', 'Section', 'IP Address', 'Date', 'Time'];
    }

    public function map($row): array
    {
        return [
            $row->campaignToken ? $row->campaignToken->scenario : '',
            $row->email,
            $row->campaignToken ? $row->campaignToken->employee_number : '',
            $row->campaignToken ? $row->campaignToken->employee_name : '',
            $row->campaignToken ? $row->campaignToken->position : '',
            $row->campaignToken ? $row->campaignToken->division : '',
            $row->campaignToken ? $row->campaignToken->department : '',
            $row->campaignToken ? $row->campaignToken->section : '',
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
                
                $sheet->setShowGridLines(false);
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A2')->getFont()->setItalic(true);
                
                $sheet->setCellValue('A1', 'Phishing Simulation - Result');
                $sheet->setCellValue('A2', 'as of ' . now()->format('F d, Y'));
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A4:K4')->getFont()->setBold(true);

                $sheet->getStyle('A4:K' . $sheet->getHighestRow())
                    ->applyFromArray(['borders' => ['allBorders' => ['borderStyle' => 'thin']]]);
            },
        ];
    }
}