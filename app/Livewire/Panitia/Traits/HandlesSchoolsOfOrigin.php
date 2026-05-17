<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\SchoolOfOrigin;
use App\Models\AcademicYear;
use App\Models\SchoolInfo;
use App\Exports\SchoolOfOriginExport;
use App\Imports\SchoolOfOriginImport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

trait HandlesSchoolsOfOrigin
{
    public $searchSchool = '';
    public $showSchoolModal = false;

    public function updatingSearchSchool()
    {
        $this->resetPage();
    }
    public $schoolId;
    public $school_nama, $school_npsn, $school_alamat, $school_kecamatan, $school_kabupaten;
    public $schoolImportFile;

    public function openSchoolModal($id = null)
    {
        $this->schoolId = $id;
        if ($id) {
            $school = SchoolOfOrigin::find($id);
            $this->school_nama = $school->nama;
            $this->school_npsn = $school->npsn;
            $this->school_alamat = $school->alamat;
            $this->school_kecamatan = $school->kecamatan;
            $this->school_kabupaten = $school->kabupaten_kota;
        } else {
            $this->reset(['school_nama', 'school_npsn', 'school_alamat', 'school_kecamatan', 'school_kabupaten']);
        }
        $this->showSchoolModal = true;
    }

    public function saveSchoolOfOrigin()
    {
        $this->validate([
            'school_nama' => 'required',
            'school_npsn' => 'nullable|numeric',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;

        $data = [
            'nama' => $this->school_nama,
            'npsn' => $this->school_npsn,
            'alamat' => $this->school_alamat,
            'kecamatan' => $this->school_kecamatan,
            'kabupaten_kota' => $this->school_kabupaten,
            'school_info_id' => $schoolId,
            'academic_year_id' => $activeYear?->id
        ];

        if ($this->schoolId) {
            SchoolOfOrigin::where('id', $this->schoolId)->update($data);
        } else {
            SchoolOfOrigin::create($data);
        }

        $this->showSchoolModal = false;
        session()->flash('success', 'Sekolah asal berhasil disimpan.');
    }

    public function deleteSchool($id)
    {
        SchoolOfOrigin::find($id)->delete();
        session()->flash('success', 'Sekolah asal berhasil dihapus.');
    }

    public function updatedSchoolImportFile()
    {
        $this->importSchoolsOfOrigin();
    }

    public function exportSchoolsOfOrigin()
    {
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;
        return Excel::download(new SchoolOfOriginExport($schoolId), 'DATA_SEKOLAH_ASAL_' . date('Ymd_His') . '.xlsx');
    }

    public function importSchoolsOfOrigin()
    {
        $this->validate([
            'schoolImportFile' => 'required|mimes:xlsx,xls|max:5120',
        ]);

        try {
            Excel::import(new SchoolOfOriginImport, $this->schoolImportFile);
            $this->reset('schoolImportFile');
            session()->flash('success', 'Data sekolah asal berhasil diimport.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }

    public function downloadImportFormat()
    {
        return Excel::download(new SchoolOfOriginExport(-1), 'FORMAT_IMPORT_SEKOLAH_ASAL.xlsx');
    }
}
