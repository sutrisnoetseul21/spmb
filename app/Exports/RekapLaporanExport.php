<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\RekapSummarySheet;
use App\Exports\Sheets\RekapDailySheet;
use App\Exports\Sheets\RekapDistributionSheet;

class RekapLaporanExport implements WithMultipleSheets
{
    use Exportable;

    protected $summary;
    protected $paths;
    protected $pathRecaps;
    protected $dailyStats;
    protected $distributionStats;

    public function __construct($summary, $paths, $pathRecaps, $dailyStats, $distributionStats)
    {
        $this->summary = $summary;
        $this->paths = $paths;
        $this->pathRecaps = $pathRecaps;
        $this->dailyStats = $dailyStats;
        $this->distributionStats = $distributionStats;
    }

    public function sheets(): array
    {
        return [
            new RekapSummarySheet($this->summary, $this->pathRecaps),
            new RekapDailySheet($this->dailyStats, $this->paths),
            new RekapDistributionSheet($this->distributionStats),
        ];
    }
}
