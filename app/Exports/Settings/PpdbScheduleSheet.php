<?php

namespace App\Exports\Settings;

use App\Models\PpdbSchedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PpdbScheduleSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return PpdbSchedule::select(
            'id', 'is_aktif', 'keterangan', 'created_at', 'updated_at',
            'academic_year_id', 'school_info_id',
            'tgl_pendaftaran_mulai', 'tgl_pendaftaran_selesai',
            'tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4',
            'tgl_ukur_jarak_1', 'tgl_ukur_jarak_2',
            'tgl_analisis_mulai', 'tgl_analisis_selesai', 'tgl_pengumuman',
            'tgl_daftar_ulang_mulai', 'tgl_daftar_ulang_selesai',
            'tgl_daftar_ulang_1', 'tgl_daftar_ulang_2', 'tgl_awal_tahun'
        )->get();
    }

    public function title(): string
    {
        return 'Jadwal_SPMB';
    }

    public function headings(): array
    {
        return [
            'id', 'is_aktif', 'keterangan', 'created_at', 'updated_at',
            'academic_year_id', 'school_info_id',
            'tgl_pendaftaran_mulai', 'tgl_pendaftaran_selesai',
            'tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4',
            'tgl_ukur_jarak_1', 'tgl_ukur_jarak_2',
            'tgl_analisis_mulai', 'tgl_analisis_selesai', 'tgl_pengumuman',
            'tgl_daftar_ulang_mulai', 'tgl_daftar_ulang_selesai',
            'tgl_daftar_ulang_1', 'tgl_daftar_ulang_2', 'tgl_awal_tahun'
        ];
    }
}
