<?php

namespace App\Livewire;

use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolInfo;
use Livewire\Component;
use Illuminate\Database\Eloquent\Collection;

class AdmissionPathManager extends Component
{
    public Collection $paths;
    public ?AcademicYear $activeYear = null;
    public ?SchoolInfo $currentSchool = null;
    
    // Stats
    public int $totalCapacity = 0;
    public int $totalAllocated = 0;
    public int $remainingCapacity = 0;
    
    // Form Properties (Pure Livewire, no Filament)
    public ?int $pathId = null;
    public string $nama = '';
    public int $kuota = 0;
    public ?int $kuota_persen = null;
    public string $dasar_seleksi = 'jarak';
    public bool $status = true;

    public bool $isEditing = false;

    protected $rules = [
        'nama' => 'required|string|max:255',
        'kuota' => 'required|integer|min:0',
        'kuota_persen' => 'nullable|integer|min:0|max:100',
        'dasar_seleksi' => 'required|in:nilai,jarak',
        'status' => 'required|boolean',
    ];

    public function mount(): void
    {
        $this->activeYear = AcademicYear::where('is_aktif', true)->first();
        $this->currentSchool = SchoolInfo::first();
        $this->loadPaths();
    }

    public function loadPaths(): void
    {
        $query = AdmissionPath::query();
        
        if ($this->activeYear) {
            $query->where('academic_year_id', $this->activeYear->id);
        }
        
        if ($this->currentSchool) {
            $query->where('school_info_id', $this->currentSchool->id);
        }

        $this->paths = $query->get();

        // Calculate Stats
        $this->totalCapacity = (int) ($this->currentSchool->daya_tampung ?? 0);
        $this->totalAllocated = (int) $this->paths->sum('kuota');
        $this->remainingCapacity = $this->totalCapacity - $this->totalAllocated;
    }

    public function editPath(int $id): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            return;
        }

        $path = AdmissionPath::find($id);
        $this->pathId = $path->id;
        $this->nama = $path->nama;
        $this->kuota = $path->kuota;
        $this->kuota_persen = $path->kuota_persen;
        $this->dasar_seleksi = $path->dasar_seleksi;
        $this->status = (bool) $path->status;
        
        $this->resetErrorBag();
        $this->isEditing = true;
    }

    public function createPath(): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            return;
        }

        $this->reset(['pathId', 'nama', 'kuota', 'kuota_persen', 'dasar_seleksi', 'status']);
        $this->status = true;
        $this->dasar_seleksi = 'jarak';
        
        $this->resetErrorBag();
        $this->isEditing = true;
    }

    public function closeForm(): void
    {
        $this->isEditing = false;
        $this->resetErrorBag();
    }

    public function updatedKuota($value): void
    {
        $schoolCapacity = (int) ($this->currentSchool->daya_tampung ?? 0);
        if ($schoolCapacity > 0 && is_numeric($value)) {
            $this->kuota_persen = round(($value / $schoolCapacity) * 100);
        } else {
            $this->kuota_persen = 0;
        }
    }

    public function save(): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            return;
        }

        $this->validate();

        // Quota Validation
        $schoolCapacity = (int) ($this->currentSchool->daya_tampung ?? 0);
        if ($schoolCapacity > 0) {
            $otherPathsQuota = AdmissionPath::where('school_info_id', $this->currentSchool->id)
                ->where('academic_year_id', $this->activeYear?->id)
                ->when($this->pathId, fn ($q) => $q->where('id', '!=', $this->pathId))
                ->sum('kuota');
            
            if (($otherPathsQuota + $this->kuota) > $schoolCapacity) {
                $available = $schoolCapacity - $otherPathsQuota;
                $this->addError('quota_limit', "Total kuota melebihi Daya Tampung ({$schoolCapacity}). Sisa tersedia: {$available}.");
                return;
            }
        }

        $kuotaPersen = 0;
        if ($schoolCapacity > 0 && is_numeric($this->kuota)) {
            $kuotaPersen = round(($this->kuota / $schoolCapacity) * 100);
        }
        $this->kuota_persen = $kuotaPersen;

        $data = [
            'nama' => $this->nama,
            'kuota' => $this->kuota,
            'kuota_persen' => $this->kuota_persen,
            'dasar_seleksi' => $this->dasar_seleksi,
            'status' => $this->status,
        ];

        if ($this->pathId) {
            AdmissionPath::find($this->pathId)->update($data);
        } else {
            $data['academic_year_id'] = $this->activeYear?->id;
            $data['school_info_id'] = $this->currentSchool?->id;
            AdmissionPath::create($data);
        }

        $this->isEditing = false;
        $this->loadPaths();
        
        $this->dispatch('path-saved');
    }

    public function deletePath(int $id): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            return;
        }

        AdmissionPath::destroy($id);
        $this->loadPaths();
    }

    public function render()
    {
        return view('livewire.admission-path-manager');
    }
}
