<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\StudentGrade;
use App\Models\AcademicYear;
use App\Models\PpdbSchedule;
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

        if (empty($scheduledDates)) return [];

        $user = auth()->user();
        return Student::query()
            ->when($user->school_info_id, fn ($query) => $query->where('school_info_id', $user->school_info_id))
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
            ->selectRaw('DATE(tanggal_mendaftar) as report_date')
            ->distinct()
            ->orderBy('report_date', 'asc')
            ->pluck('report_date')
            ->mapWithKeys(fn ($date) => [
                $date => Carbon::parse($date)->format('d M Y'),
            ])
            ->all();
    }

    public function getReportData()
    {
        $user = auth()->user();
        $schoolId = $user->school_info_id;
        $pathId = $this->admission_path_id;
        $date = $this->selected_date;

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

        // Base Query for Stats
        $baseQuery = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
            ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));

        // Available Paths for current school
        $paths = AdmissionPath::where('academic_year_id', $activeYear->id ?? null)
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->orderBy('urutan', 'asc')
            ->get();

        // Summary Counts
        $summary = [
            'total' => $baseQuery->count(),
            'laki' => (clone $baseQuery)->where('jenis_kelamin', 'L')->count(),
            'perempuan' => (clone $baseQuery)->where('jenis_kelamin', 'P')->count(),
            'hari_ini' => Student::query()
                ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                ->whereDate('tanggal_mendaftar', today())
                ->count(),
            'total_kuota' => $paths->sum('kuota'),
        ];

        // 1. Daily Stats Logic
        $dailyRaw = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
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
        $distanceRanges = DistanceRange::orderBy('min_distance', 'asc')->get();
        $scoreRanges = ScoreRange::orderBy('min_score', 'desc')->get();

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
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                        ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));
                    if ($range->min_distance !== null) $q->where('jarak_sekolah_meter', '>=', $range->min_distance);
                    if ($range->max_distance !== null) $q->where('jarak_sekolah_meter', '<', $range->max_distance);
                    
                    $stats[] = ['name' => $range->name, 'count' => $q->count()];
                }
            } elseif ($path->dasar_seleksi === 'nilai') {
                $type = 'nilai';
                foreach($scoreRanges as $range) {
                    $q = StudentGrade::whereHas('student', function($sq) use ($path, $date, $scheduledDates) {
                        $sq->where('admission_path_id', $path->id)
                           ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                           ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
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
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                        ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date))
                        ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
                        ->count()
                ];
            }

            // Calculate "Lainnya" for consistent totals
            $totalInPath = Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates)
                ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date))
                ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
                ->count();
            
            $totalInRanges = array_sum(array_column($stats, 'count'));
            
            if ($totalInPath > $totalInRanges) {
                $stats[] = [
                    'name' => 'Data Belum Lengkap / Diluar Range',
                    'count' => $totalInPath - $totalInRanges
                ];
            }

            $distributionStats[] = [
                'path' => $path,
                'type' => $type,
                'stats' => $stats,
            ];
        }

        return [
            'summary' => $summary,
            'paths' => $paths,
            'pathRecaps' => $pathRecaps,
            'dailyStats' => $dailyStats,
            'distributionStats' => $distributionStats,
            'availableDates' => $this->getAvailableDateOptions(),
        ];
    }

    public function exportExcel()
    {
        $data = $this->getReportData();
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\RekapLaporanExport(
                $data['summary'], 
                $data['paths'], 
                $data['pathRecaps'], 
                $data['dailyStats'], 
                $data['distributionStats']
            ),
            'REKAP_LAPORAN_SPMB_' . date('Ymd_His') . '.xlsx'
        );
    }

    public function render()
    {
        return view('livewire.panitia.rekap-laporan', $this->getReportData());
    }
}
