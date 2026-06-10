<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CetakBerkas extends Component
{
    public $searchStudent = '';
    public $searchResults = [];
    public $selectedStudentId = null;
    public bool $hasPermission = true;
    
    public $reportDate = '';
    public $announcementStatus = 'accepted';

    public function updatedSearchStudent($value)
    {
        if (strlen($value) < 3) {
            $this->searchResults = [];
            return;
        }

        $user = Auth::user();
        $this->searchResults = Student::query()
            ->whereNotNull('no_pendaftaran')
            ->whereIn('status_seleksi', ['draft', 'verified', 'accepted', 'rejected'])
            ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->where(function($q) use ($value) {
                $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                $q->where('nisn', $likeOperator, "%{$value}%")
                  ->orWhere('no_pendaftaran', $likeOperator, "%{$value}%")
                  ->orWhere('nama_lengkap', $likeOperator, "%{$value}%");
            })
            ->limit(10)
            ->get()
            ->toArray();
    }

    public function selectStudent($id, $name)
    {
        $this->selectedStudentId = $id;
        $this->searchStudent = $name;
        $this->searchResults = [];
    }

    public function getAvailableDatesProperty()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        if (!$activeYear) return [];

        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)
            ->whereNull('school_info_id')
            ->first();

        if (!$schedule) return [];

        return collect([
            $schedule->tgl_pendaftaran_1?->toDateString(),
            $schedule->tgl_pendaftaran_2?->toDateString(),
            $schedule->tgl_pendaftaran_3?->toDateString(),
            $schedule->tgl_pendaftaran_4?->toDateString(),
        ])->filter()->values()->all();
    }

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['cetak_berkas'] ?? false)) {
                $this->hasPermission = false;
            }
        }

        $dates = $this->availableDates;
        if (count($dates) > 0) {
            $this->reportDate = $dates[0];
        }
    }

    public function printPendaftaran()
    {
        if (!$this->selectedStudentId) {
            session()->flash('error_pendaftaran', 'Pilih siswa terlebih dahulu.');
            return;
        }

        return redirect()->route('admin.students.print', $this->selectedStudentId);
    }

    public function printLaporanHarian()
    {
        if (!$this->reportDate) {
            session()->flash('error_harian', 'Pilih tanggal terlebih dahulu.');
            return;
        }

        return redirect()->route('admin.daily-report.print', [
            'tanggal' => $this->reportDate,
            'school_info_id' => Auth::user()->school_info_id,
        ]);
    }

    public function printRekapTotal()
    {
        return redirect()->route('admin.summary-report.print', [
            'school_info_id' => Auth::user()->school_info_id,
        ]);
    }

    public function getPendingCountProperty()
    {
        $user = Auth::user();
        return Student::where('status_seleksi', 'verified')
            ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->count();
    }

    public function printPengumuman()
    {
        if ($this->pendingCount > 0) {
            session()->flash('error_pengumuman', 'Cetak Pengumuman Terkunci! Masih ada ' . $this->pendingCount . ' siswa yang belum diputuskan (Diterima/Ditolak) di dashboard verifikasi.');
            return;
        }

        return redirect()->route('admin.announcement.print', [
            'school_info_id' => Auth::user()->school_info_id,
        ]);
    }

    public function printSiswaPerSekolah()
    {
        return redirect()->route('admin.school-origin-report.print', [
            'school_info_id' => Auth::user()->school_info_id,
        ]);
    }

    public function printPindahJalur()
    {
        return redirect()->route('admin.path-change-report.print');
    }

    public function printCabutBerkasReport()
    {
        return redirect()->route('admin.withdrawn-report.print');
    }

    public function downloadExcelLengkap()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SpmbExport(Auth::user()->school_info_id),
            'SPMB_LENGKAP_' . date('Ymd_His') . '.xlsx'
        );
    }

    public function render()
    {
        return view('livewire.panitia.cetak-berkas', [
            'availableDates' => $this->availableDates
        ]);
    }
}
