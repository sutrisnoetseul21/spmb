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
            ->with(['admissionPath', 'grade'])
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
            'NO. PENDAFTARAN',
            'NAMA LENGKAP',
            'NISN',
            'JENIS KELAMIN',
            'JALUR PENDAFTARAN',
            'DASAR SELEKSI',
            'SKOR / JARAK (M)',
            'STATUS SELEKSI',
            'TANGGAL DAFTAR'
        ];
    }

    public function map($student): array
    {
        $dasar = $student->admissionPath?->dasar_seleksi === 'nilai' ? 'NILAI' : 'JARAK';
        $skor = $student->admissionPath?->dasar_seleksi === 'nilai' 
                ? ($student->grade?->skor_akhir ?? 0) 
                : ($student->jarak_sekolah_meter ?? 0);

        $statusLabel = match($student->status_seleksi) {
            'accepted' => 'DITERIMA',
            'rejected' => 'DITOLAK',
            'verified' => 'VERIFIKASI',
            default => strtoupper($student->status_seleksi)
        };

        return [
            $student->no_pendaftaran,
            $student->nama_lengkap,
            "'" . $student->nisn,
            $student->jenis_kelamin,
            $student->admissionPath?->nama,
            $dasar,
            $skor,
            $statusLabel,
            $student->created_at->format('d/m/Y H:i')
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
