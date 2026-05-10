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

class LaporanHarian extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Laporan Harian';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'Laporan Harian Pendaftaran';

    protected static string $view = 'filament.pages.laporan-harian';

    public ?string $school_info_id = null;
    public ?string $admission_path_id = null;
    public ?string $selected_date = null;

    public function mount()
    {
        $user = auth()->user();
        if ($user->school_info_id) {
            $this->school_info_id = $user->school_info_id;
        }

        $this->selected_date = array_key_first($this->getAvailableDateOptions($this->school_info_id));
    }

    public function updatedSchoolInfoId($state): void
    {
        $availableDates = $this->getAvailableDateOptions($state);

        if (! array_key_exists((string) $this->selected_date, $availableDates)) {
            $this->selected_date = array_key_first($availableDates);
        }
    }

    protected function getAvailableDateOptions(?string $schoolId = null): array
    {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->first();

        if (!$schedule) {
            // Fallback to existing students dates if no schedule defined
            return Student::query()
                ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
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

        $dates = [];
        if ($schedule->tgl_pendaftaran_1) $dates[$schedule->tgl_pendaftaran_1->format('Y-m-d')] = $schedule->tgl_pendaftaran_1->locale('id')->isoFormat('dddd, D MMMM YYYY');
        if ($schedule->tgl_pendaftaran_2) $dates[$schedule->tgl_pendaftaran_2->format('Y-m-d')] = $schedule->tgl_pendaftaran_2->locale('id')->isoFormat('dddd, D MMMM YYYY');
        if ($schedule->tgl_pendaftaran_3) $dates[$schedule->tgl_pendaftaran_3->format('Y-m-d')] = $schedule->tgl_pendaftaran_3->locale('id')->isoFormat('dddd, D MMMM YYYY');
        if ($schedule->tgl_pendaftaran_4) $dates[$schedule->tgl_pendaftaran_4->format('Y-m-d')] = $schedule->tgl_pendaftaran_4->locale('id')->isoFormat('dddd, D MMMM YYYY');

        return $dates;
    }

    protected function getViewData(): array
    {
        $schoolId = $this->school_info_id;
        $pathId = $this->admission_path_id;
        $availableDates = $this->getAvailableDateOptions($schoolId);
        $date = $this->selected_date;

        if ((! $date) || (! array_key_exists((string) $date, $availableDates))) {
            $date = array_key_first($availableDates);
            $this->selected_date = $date;
        }

        $baseQuery = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));

        $totalPendaftar = $baseQuery->count();
        
        $pathsQuery = AdmissionPath::where('status', true);
        if ($schoolId) {
            $pathsQuery->where('school_info_id', $schoolId);
        }
        $paths = $pathsQuery->get();
        
        // 1. Get detailed daily counts per path for the SELECTED DATE
        $dailyRaw = Student::query()
            ->when($schoolId, fn($q) => $q->where('school_info_id', $schoolId))
            ->when($pathId, fn($q) => $q->where('admission_path_id', $pathId))
            ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date))
            ->select(
                'admission_path_id',
                DB::raw('count(*) as count')
            )
            ->groupBy('admission_path_id')
            ->get();

        $dailyStats = [];
        if ($date) {
            $pathCounts = [];
            foreach ($dailyRaw as $item) {
                $pathCounts[$item->admission_path_id] = $item->count;
            }

            $currentDate = Carbon::parse($date);
            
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

        // 2. Get Dynamic Range Stats Per Path for the SELECTED DATE
        $pathStats = [];
        $distanceRanges = DistanceRange::all();
        $scoreRanges = ScoreRange::all();

        $pathsToReport = $pathId 
            ? AdmissionPath::where('id', $pathId)->get()
            : $paths;

        foreach ($pathsToReport as $path) {
            $stats = [];
            $type = null;

            if ($path->dasar_seleksi === 'jarak') {
                $type = 'jarak';
                foreach($distanceRanges as $range) {
                    $query = Student::where('admission_path_id', $path->id)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date));
                        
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
                    $query = StudentGrade::whereHas('student', function($q) use ($path, $date) {
                        $q->where('admission_path_id', $path->id)
                          ->when($date, fn($q2) => $q2->whereDate('tanggal_mendaftar', $date));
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
                    'name' => 'Total Pendaftar Hari Ini',
                    'count' => Student::where('admission_path_id', $path->id)
                        ->when($date, fn($q) => $q->whereDate('tanggal_mendaftar', $date))
                        ->count(),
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
            'selectedDate' => $date,
            'availableDates' => $availableDates,
        ];
    }
}
