<?php

namespace App\Livewire;

use App\Models\SchoolInfo;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class SchoolInfoManager extends Component
{
    use WithFileUploads;

    public ?SchoolInfo $school = null;
    public bool $isEditing = false;

    // Form Properties (Pure Livewire)
    public string $nama_sekolah = '';
    public string $npsn = '';
    public string $akreditasi = '';
    public string $kepala_sekolah = '';
    public $logo; // For temporary file
    public ?string $existingLogo = null;
    public $logo_kanan; // For temporary file
    public ?string $existingLogoKanan = null;
    
    public string $alamat = '';
    public string $telepon = '';
    public string $email = '';
    public string $website = '';
    public string $kecamatan = '';
    public string $kabupaten_kota = '';
    public string $kode_pos = '';
    public int $daya_tampung = 0;

    protected $rules = [
        'nama_sekolah' => 'required|string|max:255',
        'npsn' => 'required|string|max:20',
        'akreditasi' => 'nullable|string|max:255',
        'kepala_sekolah' => 'nullable|string|max:255',
        'logo' => 'nullable|image|max:1024', // 1MB Max
        'logo_kanan' => 'nullable|image|max:1024', // 1MB Max
        'alamat' => 'required|string|max:500',
        'telepon' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'website' => 'nullable|url|max:255',
        'kecamatan' => 'nullable|string|max:255',
        'kabupaten_kota' => 'nullable|string|max:255',
        'kode_pos' => 'nullable|string|max:10',
        'daya_tampung' => 'required|integer|min:1',
    ];

    public function mount(): void
    {
        $this->school = app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first();

        if ($this->school) {
            $this->nama_sekolah = $this->school->nama_sekolah ?? '';
            $this->npsn = $this->school->npsn ?? '';
            $this->akreditasi = $this->school->akreditasi ?? '';
            $this->kepala_sekolah = $this->school->kepala_sekolah ?? '';
            $this->existingLogo = $this->school->logo;
            $this->existingLogoKanan = $this->school->logo_kanan;
            $this->alamat = $this->school->alamat ?? '';
            $this->telepon = $this->school->telepon ?? '';
            $this->email = $this->school->email ?? '';
            $this->website = $this->school->website ?? '';
            $this->kecamatan = $this->school->kecamatan ?? '';
            $this->kabupaten_kota = $this->school->kabupaten_kota ?? '';
            $this->kode_pos = $this->school->kode_pos ?? '';
            $this->daya_tampung = $this->school->daya_tampung ?? 0;
        }
    }

    public function toggleEdit(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            return;
        }
        $this->isEditing = !$this->isEditing;
        if (!$this->isEditing) {
            $this->resetErrorBag();
        }
    }

    public function save(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            return;
        }

        $this->validate();

        $data = [
            'nama_sekolah' => $this->nama_sekolah,
            'npsn' => $this->npsn,
            'akreditasi' => $this->akreditasi,
            'kepala_sekolah' => $this->kepala_sekolah,
            'alamat' => $this->alamat,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'website' => $this->website,
            'kecamatan' => $this->kecamatan,
            'kabupaten_kota' => $this->kabupaten_kota,
            'kode_pos' => $this->kode_pos,
            'daya_tampung' => $this->daya_tampung,
        ];

        if ($this->logo) {
            // Delete old logo if exists
            if ($this->existingLogo) {
                Storage::disk('public')->delete($this->existingLogo);
            }
            $data['logo'] = $this->logo->store('school-logos', 'public');
            $this->existingLogo = $data['logo'];
        }

        if ($this->logo_kanan) {
            // Delete old logo if exists
            if ($this->existingLogoKanan) {
                Storage::disk('public')->delete($this->existingLogoKanan);
            }
            $data['logo_kanan'] = $this->logo_kanan->store('school-logos', 'public');
            $this->existingLogoKanan = $data['logo_kanan'];
        }

        // Use updateOrCreate if school record doesn't exist
        $this->school = SchoolInfo::updateOrCreate(
            ['id' => $this->school?->id],
            $data
        );

        $this->isEditing = false;
        
        $this->dispatch('school-info-saved');

        session()->flash('message', 'Informasi sekolah berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.school-info-manager');
    }
}
