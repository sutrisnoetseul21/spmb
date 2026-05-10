<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\SchoolInfo;
use App\Models\ScoreRange;
use App\Models\Student;
use App\Models\StudentGrade;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SummaryReportPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $schoolId = $user?->school_info_id ?: $request->integer('school_info_id');
        
        if (!$schoolId) {
            $schoolId = SchoolInfo::first()?->id;
        }

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->whereNull('school_info_id')
            ->first();

        $allowedDates = collect([
            $schedule?->tgl_pendaftaran_1?->toDateString(),
            $schedule?->tgl_pendaftaran_2?->toDateString(),
            $schedule?->tgl_pendaftaran_3?->toDateString(),
            $schedule?->tgl_pendaftaran_4?->toDateString(),
        ])->filter()->values()->all();

        $baseQuery = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates);

        $totalPendaftar = $baseQuery->count();

        $paths = AdmissionPath::query()
            ->where('status', true)
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->get();

        $dailyRaw = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates)
            ->select(
                DB::raw('DATE(tanggal_mendaftar) as date'),
                'admission_path_id',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'admission_path_id')
            ->orderBy('date', 'asc')
            ->get();

        $dailyStats = [];
        $groupedByDate = [];
        foreach ($dailyRaw as $item) {
            $groupedByDate[$item->date][$item->admission_path_id] = $item->count;
        }

        foreach ($allowedDates as $idx => $dateStr) {
            $pathCounts = $groupedByDate[$dateStr] ?? [];
            $dailyStats[] = [
                'hari' => "Hari ke-" . ($idx + 1),
                'tanggal' => Carbon::parse($dateStr)->locale('id')->translatedFormat('d F Y'),
                'total_hari_ini' => array_sum($pathCounts),
                'paths' => collect($paths)->mapWithKeys(
                    fn ($path) => [$path->id => $pathCounts[$path->id] ?? 0]
                )->all(),
            ];
        }

        $distanceRanges = DistanceRange::orderBy('min_distance', 'asc')->get();
        $scoreRanges = ScoreRange::orderBy('min_score', 'desc')->get();
        $pathStats = [];

        foreach ($paths as $path) {
            $stats = [];
            $type = null;

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';

                foreach ($distanceRanges as $range) {
                    $query = Student::where('admission_path_id', $path->id)
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                        ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates);

                    if ($range->min_distance !== null) {
                        $query->where('jarak_sekolah_meter', '>=', $range->min_distance);
                    }

                    if ($range->max_distance !== null) {
                        $query->where('jarak_sekolah_meter', '<', $range->max_distance);
                    }

                    $stats[] = [
                        'name' => $range->name,
                        'male_count' => (clone $query)->where('jenis_kelamin', 'L')->count(),
                        'female_count' => (clone $query)->where('jenis_kelamin', 'P')->count(),
                        'count' => $query->count(),
                    ];
                }
            } elseif ($path->dasar_seleksi === 'nilai') {
                $type = 'nilai';

                foreach ($scoreRanges as $range) {
                    $query = StudentGrade::whereHas('student', function ($query) use ($path, $allowedDates) {
                        $query->where('admission_path_id', $path->id)
                            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates);
                    });

                    if ($range->min_score !== null) {
                        $query->where('skor_akhir', '>=', $range->min_score);
                    }

                    if ($range->max_score !== null) {
                        $query->where('skor_akhir', '<', $range->max_score);
                    }

                    $stats[] = [
                        'name' => $range->name,
                        'male_count' => (clone $query)->whereHas('student', fn($q) => $q->where('jenis_kelamin', 'L'))->count(),
                        'female_count' => (clone $query)->whereHas('student', fn($q) => $q->where('jenis_kelamin', 'P'))->count(),
                        'count' => $query->count(),
                    ];
                }
            } else {
                $type = 'lainnya';
                $q = Student::where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates);
                $stats[] = [
                    'name' => 'Total Pendaftar Keseluruhan',
                    'male_count' => (clone $q)->where('jenis_kelamin', 'L')->count(),
                    'female_count' => (clone $q)->where('jenis_kelamin', 'P')->count(),
                    'count' => $q->count(),
                ];
            }

            // Calculate "Lainnya" if there's a mismatch
            $totalInPath = Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates)
                ->count();
            
            $totalInRanges = array_sum(array_column($stats, 'count'));
            
            if ($totalInPath > $totalInRanges) {
                $diff = $totalInPath - $totalInRanges;
                
                $totalMaleInPath = Student::where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates)
                    ->where('jenis_kelamin', 'L')
                    ->count();
                $totalFemaleInPath = Student::where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates)
                    ->where('jenis_kelamin', 'P')
                    ->count();
                
                $maleInRanges = array_sum(array_column($stats, 'male_count'));
                $femaleInRanges = array_sum(array_column($stats, 'female_count'));
                
                $stats[] = [
                    'name' => 'Data Belum Lengkap / Diluar Range',
                    'male_count' => max(0, $totalMaleInPath - $maleInRanges),
                    'female_count' => max(0, $totalFemaleInPath - $femaleInRanges),
                    'count' => $diff,
                ];
            }

            $pathStats[] = [
                'path' => $path,
                'type' => $type,
                'stats' => $stats,
            ];
        }

        $pathGrandTotals = collect($paths)->mapWithKeys(function($path) use ($dailyStats) {
            return [$path->id => collect($dailyStats)->sum(fn($s) => $s['paths'][$path->id] ?? 0)];
        })->all();

        return view('print.summary-report', [
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'totalPendaftar' => $totalPendaftar,
            'paths' => $paths,
            'dailyStats' => $dailyStats,
            'pathStats' => $pathStats,
            'pathGrandTotals' => $pathGrandTotals,
        ]);
    }
}
