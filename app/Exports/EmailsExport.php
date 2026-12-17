<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EmailsExport implements WithMultipleSheets
{
    protected $scenario;
    protected $createdAt;

    public function __construct($scenario, $createdAt)
    {
        $this->scenario = $scenario;
        $this->createdAt = $createdAt;
    }

    public function sheets(): array
    {
        return [
            new RawEmailsSheet($this->scenario, $this->createdAt),
            // new NotClickedEmailsSheet($this->scenario, $this->createdAt),
            new SummaryReportSheet($this->scenario, $this->createdAt),
        ];
    }
}