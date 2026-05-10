<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\StudentGrade;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RekapLaporan extends Component
{
    public $admission_path_id = null;
    public $selected_date = null;
    public bool $hasPermission = true;

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['rekap_laporan'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    protected function getAvailableDateOptions(): array
    {
        $user = auth()->user();
        return Student::query()
            ->when($user->school_info_id, fn ($query) => $query->where('school_info_id', $user->school_info_id))
            ->selectRaw('DATE(tanggal_mendaftar) as report_date')
            ->whereNotNull('tanggal_mendaftar')
            ->distinct()
            ->orderByDesc('report_date')
            ->pluck('report_date')
            ->mapWithKeys(fn ($date) => [
                $date => Carbon::parse($date)->format('d M Y'),
            ])
            ->all();
    }

    public function render()
    {
        $user = auth()->user();
        $schoolId = $user->school_info_id;
        $pathId = $this->admission_path_id;
        $date = $this->selected_date;

        // Base Query for Stats
        $baseQuery = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));

        // Available Paths for current school
        $paths = AdmissionPath::where('status', true)
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->get();

        // Summary Counts
        $summary = [
            'total' => $baseQuery->count(),
            'laki' => (clone $baseQuery)->where('jenis_kelamin', 'L')->count(),
            'perempuan' => (clone $baseQuery)->where('jenis_kelamin', 'P')->count(),
            'hari_ini' => Student::query()
                ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
                ->whereDate('tanggal_mendaftar', today())
                ->count(),
            'total_kuota' => $paths->sum('kuota'),
        ];

        // 1. Daily Stats Logic
        $dailyRaw = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->select(
                DB::raw('DATE(tanggal_mendaftar) as date'),
                'admission_path_id',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'admission_path_id')
            ->orderBy('date', 'desc')
            ->get();

        $dailyStats = [];
        $groupedByDate = [];
        foreach ($dailyRaw as $item) {
            if (!$item->date) continue;
            $groupedByDate[$item->date][$item->admission_path_id] = $item->count;
        }

        foreach ($groupedByDate as $dateStr => $pathCounts) {
            $currentDate = Carbon::parse($dateStr);
            $statRow = [
                'tanggal' => $currentDate->format('d M Y'),
                'total_hari_ini' => array_sum($pathCounts),
                'paths' => []
            ];
            foreach ($paths as $path) {
                $statRow['paths'][$path->id] = $pathCounts[$path->id] ?? 0;
            }
            $dailyStats[] = $statRow;
        }

        // 2. Path Detailed Recap (Quota vs Registered)
        $pathRecaps = [];
        foreach ($paths as $path) {
            $registered = Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']) // Counting "serious" participants
                ->count();
            
            $percentage = $path->kuota > 0 ? min(100, round(($registered / $path->kuota) * 100)) : 0;
            
            $pathRecaps[] = [
                'path' => $path,
                'registered' => $registered,
                'kuota' => $path->kuota,
                'percentage' => $percentage,
                'remaining' => max(0, $path->kuota - $registered)
            ];
        }

        // 3. Distribution Stats Logic
        $distributionStats = [];
        $distanceRanges = DistanceRange::all();
        $scoreRanges = ScoreRange::all();

        $pathsToReport = $pathId 
            ? AdmissionPath::where('id', $pathId)->get()
            : $paths;

        foreach ($pathsToReport as $path) {
            $stats = [];
            $type = 'lainnya';

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';
                foreach($distanceRanges as $range) {
                    $q = Student::where('admission_path_id', $path->id)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));
                    if ($range->min_distance !== null) $q->where('jarak_sekolah_meter', '>=', $range->min_distance);
                    if ($range->max_distance !== null) $q->where('jarak_sekolah_meter', '<', $range->max_distance);
                    
                    $stats[] = ['name' => $range->name, 'count' => $q->count()];
                }
            } elseif ($path->dasar_seleksi === 'nilai') {
                $type = 'nilai';
                foreach($scoreRanges as $range) {
                    $q = StudentGrade::whereHas('student', function($sq) use ($path, $date) {
                        $sq->where('admission_path_id', $path->id)
                           ->when($date, fn($d) => $d->whereDate('tanggal_mendaftar', $date));
                    });
                    if ($range->min_score !== null) $q->where('skor_akhir', '>=', $range->min_score);
                    if ($range->max_score !== null) $q->where('skor_akhir', '<', $range->max_score);
                    
                    $stats[] = ['name' => $range->name, 'count' => $q->count()];
                }
            } else {
                $stats[] = [
                    'name' => 'Pendaftar',
                    'count' => Student::where('admission_path_id', $path->id)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date))
                        ->count()
                ];
            }

            $distributionStats[] = [
                'path' => $path,
                'type' => $type,
                'stats' => $stats,
            ];
        }

        return view('livewire.panitia.rekap-laporan', [
            'summary' => $summary,
            'paths' => $paths,
            'pathRecaps' => $pathRecaps,
            'dailyStats' => $dailyStats,
            'distributionStats' => $distributionStats,
            'availableDates' => $this->getAvailableDateOptions(),
        ]);
    }
}
