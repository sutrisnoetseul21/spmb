<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapDistributionSheet implements FromArray, WithHeadings, WithTitle
{
    protected $distributionStats;

    public function __construct($distributionStats)
    {
        $this->distributionStats = $distributionStats;
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->distributionStats as $dist) {
            $data[] = ['Jalur: ' . $dist['path']->nama, '', ''];
            $data[] = ['Kategori / Range', 'Jumlah Pendaftar', ''];
            
            foreach ($dist['stats'] as $stat) {
                $data[] = [$stat['name'], $stat['count'], ''];
            }
            
            $data[] = ['', '', '']; // Empty row between paths
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Distribusi Jarak & Nilai',
            '',
            ''
        ];
    }

    public function title(): string
    {
        return 'Distribusi Jarak & Nilai';
    }
}
