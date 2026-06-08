<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use App\Models\SchoolInfo;
use Illuminate\Support\Facades\Auth;

trait HandlesAdmissionPaths
{
    public $showPathModal = false;
    public $pathId;
    public $path_nama, $path_kuota, $path_kuota_persen, $path_dasar_seleksi, $path_status, $path_urutan;

    public function openPathModal($id = null)
    {
        $this->pathId = $id;
        if ($id) {
            $path = AdmissionPath::find($id);
            $this->path_nama = $path->nama;
            $this->path_kuota = $path->kuota;
            $this->path_kuota_persen = $path->kuota_persen;
            $this->path_dasar_seleksi = $path->dasar_seleksi;
            $this->path_status = $path->status;
            $this->path_urutan = $path->urutan ?? 1;
        } else {
            $this->reset(['path_nama', 'path_kuota', 'path_kuota_persen', 'path_dasar_seleksi', 'path_status', 'path_urutan']);
            $this->path_status = true;
            $this->path_dasar_seleksi = 'jarak';
            $this->path_kuota = 0;
            $this->path_kuota_persen = 0;
            $this->path_urutan = 1;
        }
        $this->showPathModal = true;
    }

    public function updatedPathKuota($value)
    {
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;
        $school = SchoolInfo::find($schoolId);
        $dayaTampung = $school?->daya_tampung ?? 0;

        if ($dayaTampung > 0 && is_numeric($value)) {
            $this->path_kuota_persen = round(($value / $dayaTampung) * 100);
        } else {
            $this->path_kuota_persen = 0;
        }
    }

    public function savePath()
    {
        $this->validate([
            'path_nama' => 'required',
            'path_kuota' => 'required|numeric',
            'path_kuota_persen' => 'nullable|numeric',
            'path_dasar_seleksi' => 'required',
            'path_urutan' => 'required|integer|min:1',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;
        $school = SchoolInfo::find($schoolId);
        $dayaTampung = $school?->daya_tampung ?? 0;
        
        $kuotaPersen = 0;
        if ($dayaTampung > 0 && is_numeric($this->path_kuota)) {
            $kuotaPersen = round(($this->path_kuota / $dayaTampung) * 100);
        }
        $this->path_kuota_persen = $kuotaPersen;

        AdmissionPath::updateOrCreate(
            ['id' => $this->pathId],
            [
                'school_info_id' => $schoolId,
                'academic_year_id' => $activeYear->id,
                'nama' => $this->path_nama,
                'kuota' => $this->path_kuota,
                'kuota_persen' => $this->path_kuota_persen,
                'dasar_seleksi' => $this->path_dasar_seleksi,
                'status' => $this->path_status,
                'urutan' => $this->path_urutan,
            ]
        );

        $this->showPathModal = false;
        session()->flash('success', 'Jalur pendaftaran berhasil disimpan.');
    }

    public function deletePath($id)
    {
        $path = AdmissionPath::find($id);
        
        if (!$path) return;

        // Cek apakah ada siswa di jalur ini
        $studentCount = \App\Models\Student::where('admission_path_id', $id)->count();

        if ($studentCount > 0) {
            session()->flash('error', "Jalur '{$path->nama}' tidak bisa dihapus karena sudah memiliki {$studentCount} siswa terdaftar.");
            return;
        }

        $path->delete();
        session()->flash('success', 'Jalur pendaftaran berhasil dihapus.');
    }

    public function togglePathStatus(int $id): void
    {
        $path = AdmissionPath::find($id);
        if (!$path) return;

        $newStatus = !$path->status;
        $path->update(['status' => $newStatus]);

        $label = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', "Jalur '{$path->nama}' berhasil {$label}.");
    }
}
