<?php

namespace App\Exports\Sheets;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class CalonSiswaSheet implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    protected $schoolId;

    public function __construct($schoolId)
    {
        $this->schoolId = $schoolId;
    }

    public function query()
    {
        $query = Student::query()
            ->with(['admissionPath', 'parent', 'schoolOfOrigin', 'grade', 'distanceMeasurement'])
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']);
            
        if ($this->schoolId) {
            $query->where('school_info_id', $this->schoolId);
        }
        
        return $query;
    }

    public function headings(): array
    {
        return [
            'No. Pendaftaran',
            'Tanggal Mendaftar',
            'Status Seleksi',
            'Jalur Pendaftaran',
            'Sekolah Asal',
            'Nama Lengkap',
            'NISN',
            'NIK',
            'No. KK',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'No. HP',
            'Alamat',
            'Desa/Kelurahan',
            'Kecamatan',
            'Kabupaten/Kota',
            'Nama Ayah',
            'Nama Ibu',
            'Jarak Sekolah (meter)',
            'Rata-rata Rapor',
            'Nilai TKA MTK',
            'Nilai TKA B.Indo',
            'Skor Prestasi',
            'Skor Akhir',
            'Punya KIP?',
        ];
    }

    public function map($student): array
    {
        return [
            $student->no_pendaftaran,
            $student->tanggal_mendaftar ? $student->tanggal_mendaftar->format('d/m/Y') : '',
            $student->status_seleksi,
            $student->admissionPath?->nama,
            $student->schoolOfOrigin?->nama,
            $student->nama_lengkap,
            $student->nisn ? "'" . $student->nisn : '',
            $student->nik ? "'" . $student->nik : '',
            $student->no_kk ? "'" . $student->no_kk : '',
            $student->jenis_kelamin,
            $student->tempat_lahir,
            $student->tanggal_lahir ? $student->tanggal_lahir->format('d/m/Y') : '',
            $student->agama,
            ($student->no_hp ?? $student->no_hp_ortu) ? "'" . ($student->no_hp ?? $student->no_hp_ortu) : '',
            $student->alamat_jalan ?? $student->alamat_lengkap,
            $student->desa_kelurahan,
            $student->kecamatan,
            $student->kabupaten_kota,
            $student->parent?->nama_ayah,
            $student->parent?->nama_ibu,
            $student->jarak_sekolah_meter,
            $student->grade?->rata_rata_rapor,
            $student->grade?->nilai_tka_mtk,
            $student->grade?->nilai_tka_bindo,
            $student->grade?->skor_prestasi,
            $student->grade?->skor_akhir,
            $student->punya_kip ? 'Ya' : 'Tidak',
        ];
    }

    public function title(): string
    {
        return 'Data Calon Siswa';
    }
}
