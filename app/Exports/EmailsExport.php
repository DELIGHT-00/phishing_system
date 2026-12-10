<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EmailsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new RawEmailsSheet(),
            new SummaryReportSheet(),
        ];
    }
}
