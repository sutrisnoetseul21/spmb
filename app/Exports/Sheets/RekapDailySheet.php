<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapDailySheet implements FromArray, WithHeadings, WithTitle
{
    protected $dailyStats;
    protected $paths;

    public function __construct($dailyStats, $paths)
    {
        $this->dailyStats = $dailyStats;
        $this->paths = $paths;
    }

    public function array(): array
    {
        $data = [];
        foreach ($this->dailyStats as $stat) {
            $row = [
                $stat['tanggal'],
                $stat['total_hari_ini']
            ];
            foreach ($this->paths as $path) {
                $row[] = $stat['paths'][$path->id] ?? 0;
            }
            $data[] = $row;
        }

        return $data;
    }

    public function headings(): array
    {
        $headings = [
            'Tanggal',
            'Total Hari Ini'
        ];
        
        foreach ($this->paths as $path) {
            $headings[] = $path->nama;
        }

        return $headings;
    }

    public function title(): string
    {
        return 'Pendaftar Harian';
    }
}
