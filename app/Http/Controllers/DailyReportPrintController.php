<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\SchoolInfo;
use App\Models\ScoreRange;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\AcademicYear;
use App\Models\PpdbSchedule;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyReportPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $selectedDate = $request->string('tanggal')->toString() ?: now()->toDateString();
        $schoolId = $user?->school_info_id ?: $request->integer('school_info_id');
        
        if (!$schoolId) {
            $schoolId = SchoolInfo::first()?->id;
        }

        // Get Scheduled Dates
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schedule = PpdbSchedule::where('academic_year_id', $activeYear->id ?? 0)
            ->whereNull('school_info_id')
            ->first();

        $scheduledDates = [];
        if ($schedule) {
            if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
            if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
            if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
            if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
        }

        $baseQuery = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
            ->whereDate('tanggal_mendaftar', $selectedDate);

        $totalPendaftar = $baseQuery->count();

        $pathsQuery = AdmissionPath::where('status', true)
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId));

        $paths = $pathsQuery->get();

        $dailyRaw = Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
            ->whereDate('tanggal_mendaftar', $selectedDate)
            ->select('admission_path_id', DB::raw('count(*) as count'))
            ->groupBy('admission_path_id')
            ->get();

        $pathCounts = [];
        foreach ($dailyRaw as $item) {
            $pathCounts[$item->admission_path_id] = $item->count;
        }

        $currentDate = Carbon::parse($selectedDate);
        $dailyStats = [[
            'tanggal' => $currentDate->format('d M Y'),
            'total_hari_ini' => array_sum($pathCounts),
            'paths' => collect($paths)->mapWithKeys(fn ($path) => [$path->id => $pathCounts[$path->id] ?? 0])->all(),
        ]];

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
                        ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                        ->whereDate('tanggal_mendaftar', $selectedDate);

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
                    $query = StudentGrade::whereHas('student', function ($query) use ($path, $selectedDate, $scheduledDates) {
                        $query->where('admission_path_id', $path->id)
                            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                            ->whereDate('tanggal_mendaftar', $selectedDate);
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
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                    ->whereDate('tanggal_mendaftar', $selectedDate);
                $stats[] = [
                    'name' => 'Total Pendaftar Hari Ini',
                    'male_count' => (clone $q)->where('jenis_kelamin', 'L')->count(),
                    'female_count' => (clone $q)->where('jenis_kelamin', 'P')->count(),
                    'count' => $q->count(),
                ];
            }

            // Calculate "Lainnya" if there's a mismatch
            $totalInPath = Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                ->whereDate('tanggal_mendaftar', $selectedDate)
                ->count();
            
            $totalInRanges = array_sum(array_column($stats, 'count'));
            
            if ($totalInPath > $totalInRanges) {
                $diff = $totalInPath - $totalInRanges;
                
                // Get gender breakdown for the missing ones
                // This is a bit complex to get accurately without repeating logic, 
                // but we can just subtract from the total gender count.
                $totalMaleInPath = Student::where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                    ->whereDate('tanggal_mendaftar', $selectedDate)
                    ->where('jenis_kelamin', 'L')
                    ->count();
                $totalFemaleInPath = Student::where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                    ->whereDate('tanggal_mendaftar', $selectedDate)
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

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

        return view('print.daily-report', [
            'selectedDate' => $selectedDate,
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'totalPendaftar' => $totalPendaftar,
            'paths' => $paths,
            'dailyStats' => $dailyStats,
            'pathStats' => $pathStats,
            'activeYear' => $activeYear,
        ]);
    }
}
