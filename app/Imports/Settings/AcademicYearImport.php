<?php

namespace App\Imports\Settings;

use App\Models\AcademicYear;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AcademicYearImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['id'])) continue;
            
            AcademicYear::updateOrCreate(
                ['id' => $row['id']],
                [
                    'nama' => $row['nama'],
                    'tahun_mulai' => $row['tahun_mulai'],
                    'tahun_selesai' => $row['tahun_selesai'],
                    'is_aktif' => $row['is_aktif'],
                ]
            );
        }
    }
}
