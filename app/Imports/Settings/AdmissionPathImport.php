<?php

namespace App\Imports\Settings;

use App\Models\AdmissionPath;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AdmissionPathImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['nama'])) continue;
            
            AdmissionPath::updateOrCreate(
                ['id' => $row['id']],
                [
                    'nama' => $row['nama'],
                    'kuota_persen' => $row['kuota_persen'],
                    'dasar_seleksi' => $row['dasar_seleksi'],
                    'kuota' => $row['kuota'],
                    'status' => $row['status'] ?? true,
                    'academic_year_id' => $row['academic_year_id'],
                    'school_info_id' => $row['school_info_id'],
                ]
            );
        }
    }
}
