<?php

namespace App\Livewire;

use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\SchoolInfo;
use App\Models\ScoreRange;
use App\Models\Student;
use App\Models\StudentGrade;
use Livewire\Component;

class RekapitulasiPendaftaran extends Component
{
    public $type = 'overall'; // 'daily' or 'overall'
    public $selectedDate;

    public function mount()
    {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        if ($activeYear) {
            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)->whereNull('school_info_id')->first();
            $scheduledDates = [];
            if ($schedule) {
                if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
                if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
                if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
                if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
            }
            if (count($scheduledDates) > 0) {
                $this->selectedDate = $scheduledDates[0];
            } else {
                $this->selectedDate = now()->toDateString();
            }
        } else {
            $this->selectedDate = now()->toDateString();
        }
    }

    public function updatedType()
    {
        // Reset date if switching back to daily
        if ($this->type === 'daily' && !$this->selectedDate) {
            $this->mount();
        }
    }

    public function render()
    {
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        
        if (!$activeYear) {
            return view('livewire.rekapitulasi-pendaftaran', [
                'pathStats' => [],
                'school' => null,
                'scheduledDates' => [],
            ]);
        }

        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)->whereNull('school_info_id')->first();
        $scheduledDates = [];
        if ($schedule) {
            if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
            if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
            if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
            if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
        }

        $school = $currentSchool ?: SchoolInfo::first();
        $schoolId = $school?->id;

        $paths = AdmissionPath::where('academic_year_id', $activeYear->id)
            ->when($schoolId, fn ($q) => $q->where('school_info_id', $schoolId))
            ->orderBy('urutan', 'asc')
            ->get();

        $pathStats = [];
        $distanceRanges = DistanceRange::orderBy('min_distance')->get();
        $scoreRanges = ScoreRange::orderBy('min_score', 'desc')->get();

        foreach ($paths as $path) {
            $query = Student::where('admission_path_id', $path->id)
                ->where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']);

            if ($this->type === 'daily') {
                $query->whereDate('tanggal_mendaftar', $this->selectedDate);
            } elseif (!empty($scheduledDates)) {
                $query->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates);
            }

            $totalCount = $query->count();
            $stats = [];
            $type = null;

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';
                foreach ($distanceRanges as $range) {
                    $rQuery = clone $query;
                    if ($range->min_distance !== null) $rQuery->where('jarak_sekolah_meter', '>=', $range->min_distance);
                    if ($range->max_distance !== null) $rQuery->where('jarak_sekolah_meter', '<', $range->max_distance);
                    $stats[] = ['name' => $range->name, 'count' => $rQuery->count()];
                }
            } elseif ($path->dasar_seleksi === 'nilai') {
                $type = 'nilai';
                foreach ($scoreRanges as $range) {
                    $rQuery = StudentGrade::whereHas('student', function ($q) use ($path, $scheduledDates) {
                        $q->where('admission_path_id', $path->id)
                          ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']);
                        
                        if ($this->type === 'daily') {
                            $q->whereDate('tanggal_mendaftar', $this->selectedDate);
                        } elseif (!empty($scheduledDates)) {
                            $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates);
                        }
                    });
                    if ($range->min_score !== null) $rQuery->where('skor_akhir', '>=', $range->min_score);
                    if ($range->max_score !== null) $rQuery->where('skor_akhir', '<', $range->max_score);
                    $stats[] = ['name' => $range->name, 'count' => $rQuery->count()];
                }
            }

            $pathStats[] = [
                'path' => $path,
                'type' => $type,
                'total' => $totalCount,
                'stats' => $stats,
            ];
        }

        return view('livewire.rekapitulasi-pendaftaran', [
            'pathStats' => $pathStats,
            'school' => $school,
            'activeYear' => $activeYear,
            'scheduledDates' => $scheduledDates,
        ]);
    }
}
