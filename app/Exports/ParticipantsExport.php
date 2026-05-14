<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ParticipantsExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $studentIds;

    public function __construct(array $studentIds = null)
    {
        $this->studentIds = $studentIds;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Student::with(['admissionPath', 'parent', 'schoolOfOrigin', 'grade', 'distanceMeasurement']);
        
        if ($this->studentIds !== null) {
            $query->whereIn('id', $this->studentIds);
        }
        
        return $query->get();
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
            'No. Registrasi Akta',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Jumlah Saudara Kandung',
            'Anak Ke',
            'No. HP',
            'Email',
            'Alamat Jalan',
            'Dusun',
            'RT',
            'RW',
            'Desa/Kelurahan',
            'Kecamatan',
            'Kabupaten/Kota',
            'Provinsi',
            'Kode Pos',
            'Tempat Tinggal',
            'Mode Transportasi',
            'Nama Ayah',
            'NIK Ayah',
            'Tahun Lahir Ayah',
            'Pendidikan Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',
            'Nama Ibu',
            'NIK Ibu',
            'Tahun Lahir Ibu',
            'Pendidikan Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',
            'Nama Wali',
            'NIK Wali',
            'Tahun Lahir Wali',
            'Pendidikan Wali',
            'Pekerjaan Wali',
            'Penghasilan Wali',
            'Tinggi Badan (cm)',
            'Berat Badan (kg)',
            'Lingkar Kepala (cm)',
            'Jarak Sekolah (meter)',
            'Waktu Tempuh (menit)',
            'Rata-rata Rapor',
            'Nilai TKA MTK',
            'Nilai TKA B.Indo',
            'Skor Prestasi',
            'Skor Akhir',
            'Punya KIP?',
            'Nomor KIP',
            'Penerima KIP?',
            'Alasan Menolak PIP',
        ];
    }

    public function map($student): array
    {
        return [
            $student->no_pendaftaran,
            $student->tanggal_mendaftar ? $student->tanggal_mendaftar->format('d/m/Y') : '',
            $student->status_seleksi,
            $student->admissionPath?->nama ?? $student->admissionPath?->name,
            $student->schoolOfOrigin?->nama ?? $student->schoolOfOrigin?->nama_sekolah,
            $student->nama_lengkap,
            $student->nisn ? "'" . $student->nisn : '',
            $student->nik ? "'" . $student->nik : '',
            $student->no_kk ? "'" . $student->no_kk : '',
            $student->no_reg_akta ? "'" . $student->no_reg_akta : '',
            $student->jenis_kelamin,
            $student->tempat_lahir,
            $student->tanggal_lahir ? $student->tanggal_lahir->format('d/m/Y') : '',
            $student->agama,
            $student->jumlah_saudara_kandung,
            $student->anak_ke,
            ($student->no_hp ?? $student->no_hp_ortu) ? "'" . ($student->no_hp ?? $student->no_hp_ortu) : '',
            $student->email,
            $student->alamat_jalan ?? $student->alamat_lengkap,
            $student->dusun,
            $student->rt,
            $student->rw,
            $student->desa_kelurahan,
            $student->kecamatan,
            $student->kabupaten_kota,
            $student->provinsi,
            $student->kodepos,
            $student->tempat_tinggal,
            $student->mode_transportasi,
            $student->parent?->nama_ayah,
            $student->parent?->nik_ayah ? "'" . $student->parent->nik_ayah : '',
            $student->parent?->tahun_lahir_ayah,
            $student->parent?->pendidikan_ayah,
            $student->parent?->pekerjaan_ayah,
            $student->parent?->penghasilan_ayah,
            $student->parent?->nama_ibu,
            $student->parent?->nik_ibu ? "'" . $student->parent->nik_ibu : '',
            $student->parent?->tahun_lahir_ibu,
            $student->parent?->pendidikan_ibu,
            $student->parent?->pekerjaan_ibu,
            $student->parent?->penghasilan_ibu,
            $student->parent?->nama_wali,
            $student->parent?->nik_wali ? "'" . $student->parent->nik_wali : '',
            $student->parent?->tahun_lahir_wali,
            $student->parent?->pendidikan_wali,
            $student->parent?->pekerjaan_wali,
            $student->parent?->penghasilan_wali,
            $student->tinggi_badan,
            $student->berat_badan,
            $student->lingkar_kepala,
            $student->jarak_sekolah_meter,
            $student->waktu_tempuh_menit,
            $student->grade?->rata_rata_rapor,
            $student->grade?->nilai_tka_mtk,
            $student->grade?->nilai_tka_bindo,
            $student->grade?->skor_prestasi,
            $student->grade?->skor_akhir,
            $student->punya_kip ? 'Ya' : 'Tidak',
            $student->nomor_kip ? "'" . $student->nomor_kip : '',
            $student->penerima_kip ? 'Ya' : 'Tidak',
            $student->alasan_menolak_pip,
        ];
    }

    public function title(): string
    {
        return 'Data Peserta';
    }
}
