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
        $schoolId = $user?->school_info_id ?: ($request->integer('school_info_id') ?: null);

        $baseQuery = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId));

        $totalPendaftar = $baseQuery->count();

        $paths = AdmissionPath::query()
            ->where('status', true)
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->get();

        $dailyRaw = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->select(
                DB::raw('DATE(created_at) as date'),
                'admission_path_id',
                DB::raw('count(*) as count')
            )
            ->groupBy('date', 'admission_path_id')
            ->orderBy('date', 'asc')
            ->get();

        $firstRegistration = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->min('created_at');

        $dailyStats = [];

        if ($firstRegistration) {
            $startDate = Carbon::parse($firstRegistration)->startOfDay();
            $groupedByDate = [];

            foreach ($dailyRaw as $item) {
                $groupedByDate[$item->date][$item->admission_path_id] = $item->count;
            }

            foreach ($groupedByDate as $dateStr => $pathCounts) {
                $currentDate = Carbon::parse($dateStr)->startOfDay();
                $dayNumber = $startDate->diffInDays($currentDate) + 1;

                $dailyStats[] = [
                    'hari' => "Hari ke-{$dayNumber}",
                    'tanggal' => $currentDate->format('d M Y'),
                    'total_hari_ini' => array_sum($pathCounts),
                    'paths' => collect($paths)->mapWithKeys(
                        fn ($path) => [$path->id => $pathCounts[$path->id] ?? 0]
                    )->all(),
                ];
            }
        }

        $distanceRanges = DistanceRange::all();
        $scoreRanges = ScoreRange::all();
        $pathStats = [];

        foreach ($paths as $path) {
            $stats = [];
            $type = null;

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';

                foreach ($distanceRanges as $range) {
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

                foreach ($scoreRanges as $range) {
                    $query = StudentGrade::whereHas('student', function ($query) use ($path) {
                        $query->where('admission_path_id', $path->id);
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

        return view('print.summary-report', [
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'totalPendaftar' => $totalPendaftar,
            'paths' => $paths,
            'dailyStats' => $dailyStats,
            'pathStats' => $pathStats,
        ]);
    }
}
