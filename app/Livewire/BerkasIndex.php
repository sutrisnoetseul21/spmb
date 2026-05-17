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
                $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                $like = "%{$search}%";
                $q->where(function (Builder $sub) use ($like, $likeOperator) {
                    $sub->where('nama_lengkap', $likeOperator, $like)
                        ->orWhere('no_pendaftaran', $likeOperator, $like)
                        ->orWhere('nisn', $likeOperator, $like)
                        ->orWhere('nik', $likeOperator, $like);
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
