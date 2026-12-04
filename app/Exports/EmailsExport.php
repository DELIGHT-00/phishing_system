<?php

namespace App\Exports;

use App\Models\Email;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class EmailsExport implements FromQuery, WithHeadings, WithMapping, WithCustomStartCell, WithEvents, ShouldAutoSize
{
    public function query()
    {
        return Email::query()->select('email', 'ip_address', 'created_at');
    }

    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return ['Email', 'IP Address', 'Date', 'Time'];
    }

    public function map($row): array
    {
        return [
            $row->email,
            $row->ip_address,
            $row->created_at ? $row->created_at->format('Y-m-d') : '',
            $row->created_at ? $row->created_at->format('H:i:s') : '',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->setCellValue('A1', 'Phishing Simulation');
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A3:D3')->getFont()->setBold(true);
            },
        ];
    }
}
