<?php

namespace App\Livewire;

use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class FrontendParticipantList extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public string $pathFilter = '';

    public string $statusFilter = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingPathFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortField = $field;
        $this->sortDirection = $field === 'created_at' ? 'desc' : 'asc';
        $this->resetPage();
    }

    public function statusLabel(string $state): string
    {
        return match ($state) {
            'draft' => 'Draft',
            'verified' => 'Verifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'reserve' => 'Cadangan',
            'withdrawn' => 'Cabut Berkas',
            default => ucfirst(str_replace('_', ' ', $state)),
        };
    }

    public function statusClass(string $state): string
    {
        return match ($state) {
            'draft' => 'participant-badge--draft',
            'verified' => 'participant-badge--verified',
            'accepted' => 'participant-badge--accepted',
            'rejected' => 'participant-badge--rejected',
            'reserve' => 'participant-badge--reserve',
            'withdrawn' => 'participant-badge--withdrawn',
            default => 'participant-badge--draft',
        };
    }

    public function canEdit(Student $student): bool
    {
        $user = auth()->user();
        
        // Superadmin can edit
        if ($user->hasRole('superadmin')) return true;
        
        // Admin sekolah can edit
        if ($user->hasRole('admin_sekolah')) return true;
        
        // Inputer can edit if they created it
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
        
        return false;
    }

    public function canDelete(Student $student): bool
    {
        $user = auth()->user();
        
        // Superadmin can delete
        if ($user->hasRole('superadmin')) return true;
        
        // Inputer can delete if they created it
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
        
        // Admin sekolah CANNOT delete (as per instructions)
        return false;
    }

    public function deleteParticipant(int $id): void
    {
        $student = Student::find($id);
        
        if (!$student) return;

        if (!$this->canDelete($student)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki akses untuk menghapus data ini.']);
            return;
        }

        $student->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Data peserta berhasil dihapus.']);
    }

    protected function getParticipantsQuery(): Builder
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $search = trim($this->search);

        return Student::query()
            ->with([
                'admissionPath:id,nama',
                'schoolOfOrigin:id,nama',
            ])
            ->where('school_info_id', $schoolId)
            ->whereHas('academicYear', fn (Builder $query) => $query->where('is_aktif', true))
            ->when($this->pathFilter !== '', fn (Builder $query) => $query->where('admission_path_id', $this->pathFilter))
            ->when($this->statusFilter !== '', fn (Builder $query) => $query->where('status_seleksi', $this->statusFilter))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $like = "%{$search}%";

                    $subQuery
                        ->where('no_pendaftaran', 'like', $like)
                        ->orWhere('nama_lengkap', 'like', $like)
                        ->orWhere('status_seleksi', 'like', $like)
                        ->orWhereHas('schoolOfOrigin', fn (Builder $relationQuery) => $relationQuery->where('nama', 'like', $like))
                        ->orWhereHas('admissionPath', fn (Builder $relationQuery) => $relationQuery->where('nama', 'like', $like));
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
                ->orderBy('students.created_at', 'desc')
                ->orderBy('students.id', 'desc'),
        };
    }

    public function render()
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $activeYearId = $activeYear?->id;

        $pathOptions = AdmissionPath::query()
            ->where('school_info_id', $schoolId)
            ->when($activeYearId, fn (Builder $query) => $query->where('academic_year_id', $activeYearId))
            ->orderBy('nama')
            ->pluck('nama', 'id');

        $statusOptions = collect([
            'draft' => 'Draft',
            'verified' => 'Verifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'reserve' => 'Cadangan',
            'withdrawn' => 'Cabut Berkas',
        ]);

        $participants = $this->applySorting($this->getParticipantsQuery())
            ->paginate($this->perPage);

        return view('livewire.frontend-participant-list', [
            'participants' => $participants,
            'pathOptions' => $pathOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
