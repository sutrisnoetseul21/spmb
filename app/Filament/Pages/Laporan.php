<?php

namespace App\Filament\Pages;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\StudentGrade;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Laporan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Rekapitulasi';
    protected static ?string $title = 'Laporan Ringkas Pendaftaran';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.laporan';

    public ?string $school_info_id = null;
    public ?string $admission_path_id = null;

    public function mount()
    {
        $user = auth()->user();
        if ($user->school_info_id) {
            $this->school_info_id = $user->school_info_id;
        }
    }

    protected function getViewData(): array
    {
        $schoolId = $this->school_info_id;
        $pathId = $this->admission_path_id;

        $baseQuery = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId));

        $totalPendaftar = $baseQuery->count();
        
        $pathsQuery = AdmissionPath::where('status', true);
        if ($schoolId) {
            $pathsQuery->where('school_info_id', $schoolId);
        }
        $paths = $pathsQuery->get();
        
        // 1. Get daily counts per path
        $dailyRaw = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->select(
                DB::raw('DATE(created_at) as date'),
                'admission_path_id',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'admission_path_id')
            ->orderBy('date', 'asc')
            ->get();

        $firstRegistration = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->min('created_at');
            
        $dailyStats = [];

        if ($firstRegistration) {
            $startDate = Carbon::parse($firstRegistration)->startOfDay();
            
            // Group by date first
            $groupedByDate = [];
            foreach ($dailyRaw as $item) {
                $groupedByDate[$item->date][$item->admission_path_id] = $item->count;
            }

            foreach ($groupedByDate as $dateStr => $pathCounts) {
                $currentDate = Carbon::parse($dateStr)->startOfDay();
                $dayNumber = $startDate->diffInDays($currentDate) + 1;
                
                $statRow = [
                    'hari' => "Hari ke-{$dayNumber}",
                    'tanggal' => $currentDate->format('d M Y'),
                    'total_hari_ini' => array_sum($pathCounts),
                    'paths' => []
                ];

                foreach ($paths as $path) {
                    $statRow['paths'][$path->id] = $pathCounts[$path->id] ?? 0;
                }

                $dailyStats[] = $statRow;
            }
        }

        // 2. Get Dynamic Range Stats Per Path
        $pathStats = [];
        $distanceRanges = DistanceRange::all();
        $scoreRanges = ScoreRange::all();

        // If a specific path is selected, we only show that one.
        $pathsToReport = $pathId 
            ? AdmissionPath::where('id', $pathId)->get()
            : $paths;

        foreach ($pathsToReport as $path) {
            $stats = [];
            $type = null;

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';
                foreach($distanceRanges as $range) {
                    $query = Student::where('admission_path_id', $path->id);
                    if ($range->min_distance !== null) {
                        $query->where('jarak_sekolah_meter', '>=', $range->min_distance);
                    }
                    if ($range->max_distance !== null) {
                        $query->where('jarak_sekolah_meter', '<', $range->max_distance);
                    }
                    $stats[] = [
                        'name' => $range->name,
                        'count' => $query->count(),
                    ];
                }
            } elseif ($path->dasar_seleksi === 'nilai') {
                $type = 'nilai';
                foreach($scoreRanges as $range) {
                    $query = StudentGrade::whereHas('student', function($q) use ($path) {
                        $q->where('admission_path_id', $path->id);
                    });
                    if ($range->min_score !== null) {
                        $query->where('skor_akhir', '>=', $range->min_score);
                    }
                    if ($range->max_score !== null) {
                        $query->where('skor_akhir', '<', $range->max_score);
                    }
                    $stats[] = [
                        'name' => $range->name,
                        'count' => $query->count(),
                    ];
                }
            } else {
                $type = 'lainnya';
                $stats[] = [
                    'name' => 'Total Pendaftar Keseluruhan',
                    'count' => Student::where('admission_path_id', $path->id)->count(),
                ];
            }

            $pathStats[] = [
                'path' => $path,
                'type' => $type,
                'stats' => $stats,
            ];
        }

        return [
            'totalPendaftar' => $totalPendaftar,
            'paths' => $paths,
            'dailyStats' => $dailyStats,
            'pathStats' => $pathStats,
        ];
    }
}
