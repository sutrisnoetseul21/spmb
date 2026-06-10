<?php

namespace App\Livewire\Panitia;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

class VerifikasiPengumuman extends Component
{
    use WithPagination;

    public $activeTab = 'verifikasi'; // 'verifikasi' or 'pengumuman'
    public $search = '';
    public $pathFilter = '';
    public $perPage = 20;
    public $selectedStudents = [];
    public $selectAll = false;
    public bool $hasPermission = true;
    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['verifikasi'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    // Reset pagination when search or filter changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPathFilter()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingActiveTab()
    {
        $this->resetPage();
        $this->selectedStudents = [];
        $this->selectAll = false;
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->updatingActiveTab();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $activeYear = AcademicYear::where('is_aktif', true)->first();
            $paths = AdmissionPath::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->get();
            $pathObj = $paths->firstWhere('id', $this->pathFilter);
            
            $query = $this->getStudentsQuery();
            
            if ($pathObj) {
                if ($pathObj->dasar_seleksi === 'nilai') {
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
            }

            $currentPageStudents = $query->paginate($this->perPage);
            $this->selectedStudents = collect($currentPageStudents->items())->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selectedStudents = [];
        }
    }

    public function getStudentsQuery()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = Student::query()
            ->with(['admissionPath', 'statusChangeHistories.user'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($this->search, function ($q) {
                $q->where(function($sub) {
                    $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                    $sub->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                        ->orWhere('nisn', $likeOperator, '%' . $this->search . '%')
                        ->orWhere('no_pendaftaran', $likeOperator, '%' . $this->search . '%');
                });
            })
            ->when($this->pathFilter, fn($q) => $q->where('admission_path_id', $this->pathFilter));

        if ($this->activeTab === 'verifikasi') {
            // Only show verified students for final acceptance/rejection
            $query->where('status_seleksi', 'verified');
        } elseif ($this->activeTab === 'diterima') {
            // Only accepted students
            $query->where('status_seleksi', 'accepted');
        } elseif ($this->activeTab === 'ditolak') {
            // Only rejected students
            $query->where('status_seleksi', 'rejected');
        }

        return $query;
    }

    public $alasan = '';
    public $selectedStudentForAction = null;
    public $actionType = ''; // 'accepted', 'rejected', 'bulk_accepted', 'bulk_rejected'
    public $outOfRangeWarning = false;

    public function confirmAction($studentId, $type)
    {
        $this->outOfRangeWarning = false;
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        if (in_array($type, ['bulk_accepted', 'bulk_rejected'])) {
            if (empty($this->selectedStudents)) {
                session()->flash('error', 'Pilih minimal satu siswa untuk diverifikasi.');
                return;
            }
            $this->actionType = $type;
            $this->selectedStudentForAction = null;

            if ($type === 'bulk_accepted') {
                $students = Student::with('admissionPath')->whereIn('id', $this->selectedStudents)->get();
                foreach ($students as $student) {
                    $pathId = $student->admission_path_id;
                    $cacheKey = "ranking_path_{$pathId}_year_" . ($activeYear->id ?? 0);
                    $rankings = \Illuminate\Support\Facades\Cache::get($cacheKey, []);
                    $rankIndex = array_search($student->id, $rankings);
                    $rankNumber = $rankIndex !== false ? $rankIndex + 1 : 999999;
                    
                    if ($student->admissionPath && $student->admissionPath->kuota > 0) {
                        if ($rankNumber > $student->admissionPath->kuota) {
                            $this->outOfRangeWarning = true;
                            break;
                        }
                    }
                }
            }
        } else {
            $this->selectedStudentForAction = $studentId;
            $this->actionType = $type;

            if ($type === 'accepted') {
                $student = Student::with('admissionPath')->find($studentId);
                if ($student) {
                    $pathId = $student->admission_path_id;
                    $cacheKey = "ranking_path_{$pathId}_year_" . ($activeYear->id ?? 0);
                    $rankings = \Illuminate\Support\Facades\Cache::get($cacheKey, []);
                    $rankIndex = array_search($student->id, $rankings);
                    $rankNumber = $rankIndex !== false ? $rankIndex + 1 : 999999;
                    
                    if ($student->admissionPath && $student->admissionPath->kuota > 0) {
                        if ($rankNumber > $student->admissionPath->kuota) {
                            $this->outOfRangeWarning = true;
                        }
                    }
                }
            }
        }
        
        $this->alasan = '';
        $this->dispatch('show-action-modal');
    }

    public function verifyStudent()
    {
        if (in_array($this->actionType, ['bulk_accepted', 'bulk_rejected'])) {
            $this->bulkVerify();
            return;
        }

        if (!$this->selectedStudentForAction) return;

        $student = Student::findOrFail($this->selectedStudentForAction);
        $oldStatus = $student->status_seleksi;

        if ($this->actionType === 'accepted') {
            if (!$this->checkQuotaAvailable($student->admission_path_id, 1)) {
                session()->flash('error', 'Gagal memverifikasi: Kuota jalur ' . $student->admissionPath->nama . ' telah penuh.');
                $this->dispatch('hide-action-modal');
                return;
            }
        }

        $labelStatus = [
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'verified' => 'Dibatalkan Penerimaannya',
        ];

        $reasonText = $this->alasan ?: ($labelStatus[$this->actionType] . ' oleh Panitia');
        $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": " . $reasonText;

        $student->update([
            'status_seleksi' => $this->actionType,
            'edit_log' => trim(ltrim(($student->edit_log ?? '') . "\n" . $logEntry)),
        ]);

        // Record history
        \App\Models\StatusChangeHistory::create([
            'student_id' => $student->id,
            'old_status' => $oldStatus,
            'new_status' => $this->actionType,
            'changed_by_user_id' => auth()->id(),
            'alasan' => $reasonText,
        ]);

        session()->flash('success', 'Status siswa ' . $student->nama_lengkap . ' berhasil diperbarui menjadi ' . strtoupper($this->actionType));
        
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        \Illuminate\Support\Facades\Cache::forget("ranking_path_{$student->admission_path_id}_year_" . ($activeYear->id ?? 0));

        $this->dispatch('hide-action-modal');
        $this->selectedStudentForAction = null;
        $this->actionType = '';
        $this->alasan = '';
    }

    public function bulkVerify()
    {
        if (empty($this->selectedStudents)) {
            session()->flash('error', 'Pilih minimal satu siswa untuk diverifikasi.');
            $this->dispatch('hide-action-modal');
            return;
        }

        $students = Student::whereIn('id', $this->selectedStudents)->get();
        $groupedByPath = $students->groupBy('admission_path_id');
        $targetStatus = str_replace('bulk_', '', $this->actionType); // 'accepted' or 'rejected'

        DB::beginTransaction();
        try {
            if ($targetStatus === 'accepted') {
                foreach ($groupedByPath as $pathId => $pathStudents) {
                    $countToAccept = $pathStudents->count();
                    if (!$this->checkQuotaAvailable($pathId, $countToAccept)) {
                        $path = AdmissionPath::find($pathId);
                        DB::rollBack();
                        session()->flash('error', 'Verifikasi massal gagal: Kuota jalur ' . $path->nama . ' tidak mencukupi untuk menerima ' . $countToAccept . ' siswa tambahan.');
                        $this->dispatch('hide-action-modal');
                        return;
                    }
                }
            }

            // Record history for each
            $reasonText = $this->alasan ?: 'Verifikasi massal oleh Panitia';
            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": " . $reasonText;

            foreach ($students as $student) {
                \App\Models\StatusChangeHistory::create([
                    'student_id' => $student->id,
                    'old_status' => $student->status_seleksi,
                    'new_status' => $targetStatus,
                    'changed_by_user_id' => auth()->id(),
                    'alasan' => $reasonText,
                ]);

                $student->update([
                    'status_seleksi' => $targetStatus,
                    'edit_log' => trim(ltrim(($student->edit_log ?? '') . "\n" . $logEntry)),
                ]);
            }
            DB::commit();

            $activeYear = AcademicYear::where('is_aktif', true)->first();
            foreach ($groupedByPath->keys() as $pathId) {
                \Illuminate\Support\Facades\Cache::forget("ranking_path_{$pathId}_year_" . ($activeYear->id ?? 0));
            }

            session()->flash('success', count($this->selectedStudents) . ' siswa berhasil diverifikasi secara massal.');
            $this->selectedStudents = [];
            $this->selectAll = false;
            $this->alasan = '';
            $this->actionType = '';
            $this->dispatch('hide-action-modal');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            $this->dispatch('hide-action-modal');
        }
    }

    public function exportExcel()
    {
        $filename = 'Laporan_' . ucfirst($this->activeTab) . '_' . date('Y-m-d_His') . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\VerificationExport($this->search, $this->pathFilter, $this->activeTab), 
            $filename
        );
    }

    private function checkQuotaAvailable($pathId, $additionalCount = 1)
    {
        $path = AdmissionPath::findOrFail($pathId);
        if (!$path->kuota || $path->kuota <= 0) {
            return true; // No quota limit set
        }

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $currentlyAccepted = Student::where('admission_path_id', $pathId)
            ->where('status_seleksi', 'accepted')
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->count();

        return ($currentlyAccepted + $additionalCount) <= $path->kuota;
    }

    public function render()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        $paths = AdmissionPath::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->withCount([
                'students as accepted_count' => fn($q) => $q->where('status_seleksi', 'accepted'),
                'students as verified_count' => fn($q) => $q->where('status_seleksi', 'verified'),
                'students as rejected_count' => fn($q) => $q->where('status_seleksi', 'rejected'),
                'students as total_pendaftar_count' => fn($q) => $q->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']),
            ])
            ->orderBy('id')
            ->get();

        if (empty($this->pathFilter) && $paths->count() > 0) {
            $this->pathFilter = $paths->first()->id;
        }

        // 1. Get ranked student IDs for the ACTIVE path only
        $pathRankings = [];
        $pId = $this->pathFilter;
        $pathObj = $paths->firstWhere('id', $pId);
        
        if ($pathObj) {
            $cacheKey = "ranking_path_{$pId}_year_" . ($activeYear->id ?? 0);
            
            $pathRankings[$pId] = \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function() use ($pId, $pathObj) {
                $allSortedQuery = Student::where('admission_path_id', $pId)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve', 'rejected']);

                if ($pathObj->dasar_seleksi === 'nilai') {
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
                
                return $allSortedQuery->pluck('id')->toArray();
            });
        }

        // 2. Build Main Query for Display
        $query = $this->getStudentsQuery();

        // Apply Ranking Sort for the active path
        if ($pathObj) {
            if ($pathObj->dasar_seleksi === 'nilai') {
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
        }

        $students = $query->paginate($this->perPage);

        // Append ranking data
        $students->getCollection()->transform(function ($student) use ($pathRankings) {
            $allIds = $pathRankings[$student->admission_path_id] ?? [];
            $rankIndex = array_search($student->id, $allIds);
            $student->rank_number = $rankIndex !== false ? $rankIndex + 1 : '-';
            return $student;
        });

        return view('livewire.panitia.verifikasi-pengumuman', [
            'students' => $students,
            'paths' => $paths,
        ]);
    }
}
