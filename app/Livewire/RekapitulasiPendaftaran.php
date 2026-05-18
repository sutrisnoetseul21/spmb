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
        $this->selectedDate = now()->toDateString();
    }

    public function updatedType()
    {
        // Reset date if switching back to daily
        if ($this->type === 'daily' && !$this->selectedDate) {
            $this->selectedDate = now()->toDateString();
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
            ]);
        }

        $school = $currentSchool ?: SchoolInfo::first();
        $schoolId = $school?->id;

        $paths = AdmissionPath::where('status', true)
            ->where('academic_year_id', $activeYear->id)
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
                $query->whereDate('created_at', $this->selectedDate);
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
                    $rQuery = StudentGrade::whereHas('student', function ($q) use ($path) {
                        $q->where('admission_path_id', $path->id)
                          ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']);
                        if ($this->type === 'daily') $q->whereDate('created_at', $this->selectedDate);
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
        ]);
    }
}
