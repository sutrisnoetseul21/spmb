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
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->orderBy('urutan', 'asc');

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
        $outOfRangeStudents = [];

        foreach ($paths as $path) {
            $stats = [];
            $type = null;
            $allStudentIdsInPath = Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                ->whereDate('tanggal_mendaftar', $selectedDate)
                ->pluck('id')
                ->toArray();
            $studentIdsInRanges = [];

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

                    $studentIdsInRanges = array_merge($studentIdsInRanges, (clone $query)->pluck('id')->toArray());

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

                    $studentIdsInRanges = array_merge($studentIdsInRanges, (clone $query)->pluck('student_id')->toArray());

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
                    
                $studentIdsInRanges = $allStudentIdsInPath; // ALL in range
                
                $stats[] = [
                    'name' => 'Total Pendaftar Hari Ini',
                    'male_count' => (clone $q)->where('jenis_kelamin', 'L')->count(),
                    'female_count' => (clone $q)->where('jenis_kelamin', 'P')->count(),
                    'count' => $q->count(),
                ];
            }

            // Calculate "Lainnya" if there's a mismatch
            $totalInPath = count($allStudentIdsInPath);
            $studentIdsInRanges = array_unique($studentIdsInRanges);
            $totalInRanges = count($studentIdsInRanges);
            
            if ($totalInPath > $totalInRanges) {
                $diff = $totalInPath - $totalInRanges;
                
                $missingIds = array_diff($allStudentIdsInPath, $studentIdsInRanges);
                $missingStudents = Student::whereIn('id', $missingIds)->get();
                
                foreach ($missingStudents as $ms) {
                    $reason = $type === 'jarak' ? 'Jarak (' . ($ms->jarak_sekolah_meter ?? 'Kosong') . ' m)' : 'Nilai (' . ($ms->grade?->skor_akhir ?? 'Kosong') . ')';
                    $outOfRangeStudents[] = [
                        'nama' => $ms->nama_lengkap,
                        'no_pendaftaran' => $ms->no_pendaftaran,
                        'jalur' => $path->nama,
                        'alasan' => $reason
                    ];
                }
                
                $totalMaleInPath = Student::whereIn('id', $allStudentIdsInPath)->where('jenis_kelamin', 'L')->count();
                $totalFemaleInPath = Student::whereIn('id', $allStudentIdsInPath)->where('jenis_kelamin', 'P')->count();
                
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

        // Get students per path for the attachment page
        $studentsPerPath = [];
        foreach ($paths as $path) {
            $studentsPerPath[$path->id] = Student::with(['schoolOfOrigin', 'grade', 'admissionPath'])
                ->where('admission_path_id', $path->id)
                ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                ->whereDate('tanggal_mendaftar', $selectedDate)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
        }

        return view('print.daily-report', [
            'selectedDate' => $selectedDate,
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'totalPendaftar' => $totalPendaftar,
            'paths' => $paths,
            'dailyStats' => $dailyStats,
            'pathStats' => $pathStats,
            'activeYear' => $activeYear,
            'outOfRangeStudents' => collect($outOfRangeStudents),
            'studentsPerPath' => $studentsPerPath,
        ]);
    }
}
