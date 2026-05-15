<?php

namespace App\Imports\Settings;

use App\Models\PpdbSchedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PpdbScheduleImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['id'])) continue;
            
            PpdbSchedule::updateOrCreate(
                ['id' => $row['id']],
                [
                    'is_aktif' => $row['is_aktif'],
                    'keterangan' => $row['keterangan'],
                    'academic_year_id' => $row['academic_year_id'],
                    'school_info_id' => $row['school_info_id'],
                    'tgl_pendaftaran_mulai' => $row['tgl_pendaftaran_mulai'],
                    'tgl_pendaftaran_selesai' => $row['tgl_pendaftaran_selesai'],
                    'tgl_pendaftaran_1' => $row['tgl_pendaftaran_1'],
                    'tgl_pendaftaran_2' => $row['tgl_pendaftaran_2'],
                    'tgl_pendaftaran_3' => $row['tgl_pendaftaran_3'],
                    'tgl_pendaftaran_4' => $row['tgl_pendaftaran_4'],
                    'tgl_ukur_jarak_1' => $row['tgl_ukur_jarak_1'],
                    'tgl_ukur_jarak_2' => $row['tgl_ukur_jarak_2'],
                    'tgl_analisis_mulai' => $row['tgl_analisis_mulai'],
                    'tgl_analisis_selesai' => $row['tgl_analisis_selesai'],
                    'tgl_pengumuman' => $row['tgl_pengumuman'],
                    'tgl_daftar_ulang_mulai' => $row['tgl_daftar_ulang_mulai'],
                    'tgl_daftar_ulang_selesai' => $row['tgl_daftar_ulang_selesai'],
                    'tgl_daftar_ulang_1' => $row['tgl_daftar_ulang_1'],
                    'tgl_daftar_ulang_2' => $row['tgl_daftar_ulang_2'],
                    'tgl_awal_tahun' => $row['tgl_awal_tahun'],
                ]
            );
        }
    }
}
