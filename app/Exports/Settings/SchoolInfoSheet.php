<?php

namespace App\Exports\Settings;

use App\Models\SchoolInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolInfoSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return SchoolInfo::select(
            'id', 'nama_sekolah', 'slug', 'domain', 'npsn', 'nss', 'alamat',
            'kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos',
            'telepon', 'email', 'website', 'kepala_sekolah', 'nip_ks',
            'nama_ketua_panitia', 'nip_ketua_panitia', 'akreditasi', 'daya_tampung',
            'logo', 'logo_kanan', 'created_at', 'updated_at'
        )->get();
    }

    public function title(): string
    {
        return 'Profil_Sekolah';
    }

    public function headings(): array
    {
        return [
            'id', 'nama_sekolah', 'slug', 'domain', 'npsn', 'nss', 'alamat',
            'kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos',
            'telepon', 'email', 'website', 'kepala_sekolah', 'nip_ks',
            'nama_ketua_panitia', 'nip_ketua_panitia', 'akreditasi', 'daya_tampung',
            'logo', 'logo_kanan', 'created_at', 'updated_at'
        ];
    }
}
