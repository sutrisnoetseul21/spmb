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
    
    public string $currentTab = 'verified'; // verified, draft, withdrawn, deleted
    public bool $showDeleteModal = false;
    public $selectedStudentId; // Can be single ID or array of IDs for bulk
    public string $deleteReason = '';
    
    public array $selectedParticipants = [];
    public bool $selectAll = false;
    public bool $confirmDeleteCheck = false;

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

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedParticipants = $this->getParticipantsQuery()
                ->paginate($this->perPage)
                ->pluck('id')
                ->map(fn($id) => (string)$id)
                ->toArray();
        } else {
            $this->selectedParticipants = [];
        }
    }

    public function updatedSelectedParticipants(): void
    {
        $this->selectAll = false;
    }

    public function setTab(string $tab): void
    {
        $this->currentTab = $tab;
        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->statusFilter = ''; // Reset status filter when changing tab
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
        $this->selectedStudentId = $id;
        $this->deleteReason = '';
        $this->confirmDeleteCheck = false;
        $this->showDeleteModal = true;
    }

    public function confirmDelete(): void
    {
        $this->validate([
            'deleteReason' => 'required|min:5',
        ], [
            'deleteReason.required' => 'Alasan penghapusan wajib diisi.',
            'deleteReason.min' => 'Alasan minimal 5 karakter.',
        ]);

        $ids = is_array($this->selectedStudentId) ? $this->selectedStudentId : [$this->selectedStudentId];
        
        foreach ($ids as $id) {
            $student = Student::find($id);
            if ($student && $this->canDelete($student)) {
                $student->update([
                    'deleted_by' => auth()->id(),
                    'alasan_hapus' => $this->deleteReason,
                ]);
                $student->delete();
            }
        }
        
        $this->showDeleteModal = false;
        $this->selectedStudentId = null;
        $this->deleteReason = '';
        $this->selectedParticipants = [];
        $this->selectAll = false;

        $this->dispatch('notify', ['type' => 'success', 'message' => count($ids) . ' data peserta berhasil dipindahkan ke Sampah.']);
    }

    public function bulkDelete(): void
    {
        if (empty($this->selectedParticipants)) return;
        
        $this->selectedStudentId = $this->selectedParticipants;
        $this->deleteReason = '';
        $this->confirmDeleteCheck = false;
        $this->showDeleteModal = true;
    }

    public function bulkVerify(): void
    {
        if (empty($this->selectedParticipants)) return;

        $count = 0;
        foreach ($this->selectedParticipants as $id) {
            $student = Student::find($id);
            if ($student && $student->status_seleksi === 'draft') {
                $student->update(['status_seleksi' => 'verified']);
                $count++;
            }
        }

        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => "$count peserta berhasil diverifikasi."]);
    }

    public function restoreParticipant(int $id): void
    {
        $student = Student::withTrashed()->find($id);
        if ($student) {
            $student->restore();
            $student->update([
                'deleted_by' => null,
                'alasan_hapus' => null,
            ]);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data peserta berhasil dipulihkan.']);
        }
    }

    protected function getParticipantsQuery(): Builder
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $search = trim($this->search);

        $query = Student::query()
            ->with([
                'admissionPath:id,nama',
                'schoolOfOrigin:id,nama',
                'deletedBy:id,name',
            ])
            ->where('school_info_id', $schoolId)
            ->whereHas('academicYear', fn (Builder $query) => $query->where('is_aktif', true));

        // Filter based on Tab
        if ($this->currentTab === 'deleted') {
            $query->onlyTrashed();
        } else {
            if ($this->currentTab === 'verified') {
                $query->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve']);
            } elseif ($this->currentTab === 'draft') {
                $query->where('status_seleksi', 'draft');
            } elseif ($this->currentTab === 'withdrawn') {
                $query->where('status_seleksi', 'withdrawn');
            }
        }

        return $query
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
