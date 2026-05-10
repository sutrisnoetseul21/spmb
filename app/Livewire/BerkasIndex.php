<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AdmissionPath;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class BerkasIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $pathFilter = '';
    public int $perPage = 10;
    public bool $hasPermission = true;

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['berkas_siswa'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPathFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

        $pathOptions = AdmissionPath::query()
            ->where('school_info_id', $schoolId)
            ->when($activeYear, fn(Builder $q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('nama')
            ->pluck('nama', 'id');

        $search = trim($this->search);

        $students = Student::query()
            ->with(['admissionPath:id,nama', 'schoolOfOrigin:id,nama', 'documents'])
            ->where('school_info_id', $schoolId)
            ->whereHas('academicYear', fn(Builder $q) => $q->where('is_aktif', true))
            ->when($this->pathFilter !== '', fn(Builder $q) => $q->where('admission_path_id', $this->pathFilter))
            ->when($search !== '', function (Builder $q) use ($search) {
                $like = "%{$search}%";
                $q->where(function (Builder $sub) use ($like) {
                    $sub->where('nama_lengkap', 'like', $like)
                        ->orWhere('no_pendaftaran', 'like', $like)
                        ->orWhere('nisn', 'like', $like)
                        ->orWhere('nik', 'like', $like);
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate($this->perPage);

        return view('livewire.berkas-index', [
            'students' => $students,
            'pathOptions' => $pathOptions,
        ]);
    }
}
