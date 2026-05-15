<?php

namespace App\Imports\Settings;

use App\Models\SchoolInfo;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SchoolInfoImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['id'])) continue;
            
            SchoolInfo::updateOrCreate(
                ['id' => $row['id']],
                [
                    'nama_sekolah' => $row['nama_sekolah'],
                    'slug' => $row['slug'],
                    'domain' => $row['domain'],
                    'npsn' => $row['npsn'],
                    'nss' => $row['nss'],
                    'alamat' => $row['alamat'],
                    'kelurahan' => $row['kelurahan'],
                    'kecamatan' => $row['kecamatan'],
                    'kabupaten_kota' => $row['kabupaten_kota'],
                    'provinsi' => $row['provinsi'],
                    'kode_pos' => $row['kode_pos'],
                    'telepon' => $row['telepon'],
                    'email' => $row['email'],
                    'website' => $row['website'],
                    'kepala_sekolah' => $row['kepala_sekolah'],
                    'nip_ks' => $row['nip_ks'],
                    'nama_ketua_panitia' => $row['nama_ketua_panitia'],
                    'nip_ketua_panitia' => $row['nip_ketua_panitia'],
                    'akreditasi' => $row['akreditasi'],
                    'daya_tampung' => $row['daya_tampung'],
                ]
            );
        }
    }
}
