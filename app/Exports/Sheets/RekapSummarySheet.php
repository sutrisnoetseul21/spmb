<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapSummarySheet implements FromArray, WithHeadings, WithTitle
{
    protected $summary;
    protected $pathRecaps;

    public function __construct($summary, $pathRecaps)
    {
        $this->summary = $summary;
        $this->pathRecaps = $pathRecaps;
    }

    public function array(): array
    {
        $data = [
            ['Total Pendaftar', $this->summary['total']],
            ['Laki-laki', $this->summary['laki']],
            ['Perempuan', $this->summary['perempuan']],
            ['Pendaftar Hari Ini', $this->summary['hari_ini']],
            ['Total Kuota Global', $this->summary['total_kuota']],
            ['', ''], // Empty row
            ['Detail Per Jalur', '', '', '', ''],
            ['Jalur', 'Pendaftar', 'Kuota', 'Persentase', 'Sisa Kuota']
        ];

        foreach ($this->pathRecaps as $recap) {
            $data[] = [
                $recap['path']->nama,
                $recap['registered'],
                $recap['kuota'],
                $recap['percentage'] . '%',
                $recap['remaining']
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Metrik',
            'Nilai',
            '',
            '',
            ''
        ];
    }

    public function title(): string
    {
        return 'Ringkasan Global';
    }
}
