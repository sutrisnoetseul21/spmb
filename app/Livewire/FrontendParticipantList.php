<?php

namespace App\Livewire;

use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\Student;
use App\Models\SchoolInfo;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;
use App\Livewire\Traits\StudentTableConfiguration;
use App\Livewire\Traits\StudentTableActions;
use App\Livewire\Traits\StudentDistanceManagement;
use App\Livewire\Traits\StudentBulkActions;
use App\Livewire\Traits\StudentQuickEdit;

class FrontendParticipantList extends Component
{
    use WithPagination;
    use StudentTableConfiguration;
    use StudentTableActions;
    use StudentDistanceManagement;
    use StudentBulkActions;
    use StudentQuickEdit;

    public string $search = '';
    public int $perPage = 10;
    public string $pathFilter = '';
    public string $statusFilter = '';
    public bool $hasPermission = true;

    // Additional View Properties
    public $viewUkurJarakStudentId;
    public $showUkurJarakViewModal = false;

    public function mount(): void
    {
        if (session()->has('participant_list_columns')) {
            $this->visibleColumns = array_merge($this->visibleColumns, session('participant_list_columns'));
        }

        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $hasDaftarPeserta = auth()->user()->dashboard_permissions['daftar_peserta'] ?? false;
            $hasBerkasSiswa = auth()->user()->dashboard_permissions['berkas_siswa'] ?? false;
            
            if (!$hasDaftarPeserta && !$hasBerkasSiswa) {
                $this->hasPermission = false;
                return;
            }
        }
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingPerPage(): void { $this->resetPage(); }
    public function updatingPathFilter(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function openUkurJarakViewModal(int $id): void
    {
        $this->viewUkurJarakStudentId = $id;
        $this->showUkurJarakViewModal = true;
    }

    public function getUkurJarakStudentProperty()
    {
        if (!$this->viewUkurJarakStudentId) return null;
        return Student::with('documents')->find($this->viewUkurJarakStudentId);
    }

    public function getSelectedStudentProperty()
    {
        return Student::find($this->selectedStudentId);
    }

    public function getStatusHistoriesProperty()
    {
        if (!$this->selectedStudentId) return collect();
        return \App\Models\StatusChangeHistory::where('student_id', $this->selectedStudentId)
            ->with('user')
            ->latest()
            ->get();
    }

    public function exportExcel()
    {
        $query = $this->getParticipantsQuery();
        $ids = $query->pluck('students.id')->toArray();
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ParticipantsExport($ids),
            'DATA_PESERTA_' . strtoupper($this->currentTab) . '_' . date('Ymd_His') . '.xlsx'
        );
    }

    protected function getParticipantsQuery(): Builder
    {
        $schoolId = auth()->user()->school_info_id ?: SchoolInfo::first()?->id;
        $search = trim($this->search);

        $query = Student::query()
            ->with([
                'admissionPath:id,nama,dasar_seleksi',
                'schoolOfOrigin:id,nama',
                'deletedBy:id,name',
                'createdBy:id,name',
                'grade',
                'documents',
            ])
            ->where('school_info_id', $schoolId)
            ->whereHas('academicYear', fn (Builder $query) => $query->where('is_aktif', true));

        if ($this->currentTab === 'deleted') {
            $query->onlyTrashed();
        } else {
            if ($this->currentTab === 'verified') {
                $query->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve', 'withdrawn']);
            } elseif ($this->currentTab === 'draft') {
                $query->where('status_seleksi', 'draft')
                      ->whereNotNull('admission_path_id');
            }
        }

        return $query
            ->when($this->pathFilter !== '', fn (Builder $query) => $query->where('admission_path_id', $this->pathFilter))
            ->when($this->statusFilter !== '', fn (Builder $query) => $query->where('status_seleksi', $this->statusFilter))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                $query->where(function (Builder $subQuery) use ($search, $likeOperator): void {
                    $like = "%{$search}%";
                    $subQuery
                        ->where('no_pendaftaran', $likeOperator, $like)
                        ->orWhere('nama_lengkap', $likeOperator, $like)
                        ->orWhere('status_seleksi', $likeOperator, $like)
                        ->orWhereHas('schoolOfOrigin', fn (Builder $relationQuery) => $relationQuery->where('nama', $likeOperator, $like))
                        ->orWhereHas('admissionPath', fn (Builder $relationQuery) => $relationQuery->where('nama', $likeOperator, $like));
                });
            });
    }

    protected function applySorting(Builder $query): Builder
    {
        return match ($this->sortField) {
            'asal_sekolah' => $query
                ->orderBy(
                    SchoolOfOrigin::select('nama')
                        ->whereColumn('school_of_origins.id', 'students.school_of_origin_id'),
                    $this->sortDirection,
                )
                ->orderBy('students.nama_lengkap'),
            'jalur_masuk' => $query
                ->orderBy(
                    AdmissionPath::select('nama')
                        ->whereColumn('admission_paths.id', 'students.admission_path_id'),
                    $this->sortDirection,
                )
                ->orderBy('students.nama_lengkap'),
            'no_pendaftaran', 'nama_lengkap', 'status_seleksi', 'created_at' => $query
                ->orderBy("students.{$this->sortField}", $this->sortDirection)
                ->orderBy('students.id', 'desc'),
            default => $query
                ->orderBy('students.nama_lengkap', 'asc')
                ->orderBy('students.id', 'desc'),
        };
    }

    public function render()
    {
        $schoolId = auth()->user()->school_info_id ?: SchoolInfo::first()?->id;
        $activeYearId = AcademicYear::where('is_aktif', true)->first()?->id;

        $pathOptions = AdmissionPath::query()
            ->where('school_info_id', $schoolId)
            ->when($activeYearId, fn (Builder $query) => $query->where('academic_year_id', $activeYearId))
            ->orderBy('nama')
            ->pluck('nama', 'id');

        $statusOptions = collect(['draft' => 'Draft', 'verified' => 'Verifikasi']);

        $participants = $this->applySorting($this->getParticipantsQuery())->paginate($this->perPage);

        return view('livewire.frontend-participant-list', [
            'participants' => $participants,
            'pathOptions' => $pathOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
