<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

class LiveRanking extends Component
{
    use WithPagination;

    public $search = '';
    public $pathId = null;
    public $perPage = 10;
    public bool $hasPermission = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'pathId' => ['except' => null],
    ];

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['live_ranking'] ?? false)) {
                $this->hasPermission = false;
            }
        }

        if (!$this->pathId) {
            $user = auth()->user();
            $activeYear = AcademicYear::where('is_aktif', true)->first();
            $firstPath = AdmissionPath::where('academic_year_id', $activeYear->id ?? null)
                ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
                ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                ->orderBy('urutan', 'asc')
                ->first();
            
            if ($firstPath) {
                $this->pathId = $firstPath->id;
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPathId()
    {
        $this->resetPage();
    }

    public function getSelectedPathProperty()
    {
        return AdmissionPath::find($this->pathId);
    }

    public function getAvailablePathsProperty()
    {
        $user = auth()->user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        return AdmissionPath::where('academic_year_id', $activeYear->id ?? null)
            ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('urutan', 'asc')
            ->get();
    }

    public function render()
    {
        $path = $this->selectedPath;
        if (!$path) {
            return view('livewire.panitia.live-ranking', [
                'students' => collect(),
                'availablePaths' => $this->availablePaths
            ]);
        }

        // 1. Get all IDs in sorted order to determine ranking numbers
        $allSortedQuery = Student::where('admission_path_id', $this->pathId)
            ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);

        if ($path->dasar_seleksi === 'nilai') {
            $allSortedQuery->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                ->orderBy('students.tanggal_lahir', 'ASC')
                ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                ->orderBy('students.created_at', 'ASC')
                ->select('students.id');
        } else {
            $allSortedQuery->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                ->orderBy('students.tanggal_lahir', 'ASC')
                ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                ->orderBy('students.created_at', 'ASC')
                ->select('students.id');
        }

        $allIds = $allSortedQuery->pluck('id')->toArray();

        $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        // 2. Main Query for Display with Pagination
        $query = Student::with('grade')
            ->where('admission_path_id', $this->pathId)
            ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
            ->when($this->search, function($q) use ($likeOperator) {
                $q->where(function($sub) use ($likeOperator) {
                    $sub->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('no_pendaftaran', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('nisn', $likeOperator, '%' . $this->search . '%');
                });
            });

        // Apply same sorting for the display query
        if ($path->dasar_seleksi === 'nilai') {
            $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                ->orderBy('students.tanggal_lahir', 'ASC')
                ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                ->orderBy('students.created_at', 'ASC')
                ->select('students.*');
        } else {
            $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                ->orderBy('students.tanggal_lahir', 'ASC')
                ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                ->orderBy('students.created_at', 'ASC')
                ->select('students.*');
        }

        $students = $query->paginate($this->perPage);

        // Append ranking data to each student model
        $students->getCollection()->transform(function ($student) use ($allIds, $path) {
            $rankIndex = array_search($student->id, $allIds);
            $student->rank_number = $rankIndex !== false ? $rankIndex + 1 : '-';
            $student->is_safe = ($rankIndex !== false && ($rankIndex + 1) <= $path->kuota);
            return $student;
        });

        return view('livewire.panitia.live-ranking', [
            'students' => $students,
            'availablePaths' => $this->availablePaths,
            'path' => $path
        ]);
    }
}
