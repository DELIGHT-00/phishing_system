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
        return 'A3';
    }

    public function headings(): array
    {
        return ['Scenario', 'Email', 'IP Address', 'Date', 'Time'];
    }

    public function map($row): array
    {
        return [
            $row->campaignToken ? $row->campaignToken->scenario : '',
            $row->email,
            $row->ip_address,
            $row->created_at ? $row->created_at->format('Y-m-d') : '',
            $row->created_at ? $row->created_at->format('H:i:s') : '',
        ];
    }

    public function title(): string
    {
        return 'Raw';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->setCellValue('A1', 'Phishing Simulation - Result');
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A3:E3')->getFont()->setBold(true);
            },
        ];
    }
}