<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\AcademicYear;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VerificationExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    protected $search;
    protected $pathFilter;
    protected $activeTab;

    public function __construct($search = '', $pathFilter = '', $activeTab = 'verifikasi')
    {
        $this->search = $search;
        $this->pathFilter = $pathFilter;
        $this->activeTab = $activeTab;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = Student::query()
            ->with(['admissionPath', 'parent', 'schoolOfOrigin', 'grade', 'distanceMeasurement'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($this->search, function ($q) {
                $q->where(function($sub) {
                    $sub->where('nama_lengkap', 'like', '%' . $this->search . '%')
                        ->orWhere('nisn', 'like', '%' . $this->search . '%')
                        ->orWhere('no_pendaftaran', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->pathFilter, fn($q) => $q->where('admission_path_id', $this->pathFilter));

        if ($this->activeTab === 'verifikasi') {
            $query->where('status_seleksi', 'verified');
        } elseif ($this->activeTab === 'diterima') {
            $query->where('status_seleksi', 'accepted');
        } elseif ($this->activeTab === 'ditolak') {
            $query->where('status_seleksi', 'rejected');
        }

        // Sort by path, then ranking criteria
        $query->orderBy('admission_path_id');
        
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
            $student->tanggal_mendaftar ? $student->tanggal_mendaftar->format('d/m/Y') : $student->created_at->format('d/m/Y'),
            strtoupper($student->status_seleksi),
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

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F5BD7']]],
        ];
    }

    public function title(): string
    {
        return 'Data Verifikasi ' . ucfirst($this->activeTab);
    }
}
