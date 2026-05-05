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
    public $selectedStudents = [];
    public $selectAll = false;

    // Reset pagination when search or filter changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPathFilter()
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
            $this->selectedStudents = $this->getStudentsQuery()->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selectedStudents = [];
        }
    }

    public function getStudentsQuery()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = Student::query()
            ->with(['admissionPath'])
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->when($this->search, function ($q) {
                $q->where(function($sub) {
                    $sub->where('nama_lengkap', 'like', '%' . $this->search . '%')
                        ->orWhere('nisn', 'like', '%' . $this->search . '%')
                        ->orWhere('no_pendaftaran', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->pathFilter, fn($q) => $q->where('admission_path_id', $this->pathFilter));

        if ($this->activeTab === 'verifikasi') {
            // Include students waiting for verification (or needing revision). Exclude 'accepted' and 'rejected'.
            $query->whereNotIn('status_seleksi', ['accepted', 'rejected']);
        } else {
            // Tab Pengumuman: Only accepted
            $query->where('status_seleksi', 'accepted');
        }

        return $query;
    }

    public function verifyStudent($studentId, $status)
    {
        // Status can be 'accepted', 'rejected', 'reserve', 'revisi' (if supported, else we just use verified for now)
        // Let's assume 'accepted' means passed verifikasi.
        $student = Student::findOrFail($studentId);

        if ($status === 'accepted') {
            if (!$this->checkQuotaAvailable($student->admission_path_id, 1)) {
                session()->flash('error', 'Gagal memverifikasi: Kuota jalur ' . $student->admissionPath->nama . ' telah penuh.');
                return;
            }
        }

        $student->update(['status_seleksi' => $status]);
        session()->flash('success', 'Status siswa berhasil diperbarui menjadi ' . strtoupper($status));
    }

    public function bulkVerify()
    {
        if (empty($this->selectedStudents)) {
            session()->flash('error', 'Pilih minimal satu siswa untuk diverifikasi.');
            return;
        }

        // Group selected students by their admission path to check quotas
        $students = Student::whereIn('id', $this->selectedStudents)->get();
        $groupedByPath = $students->groupBy('admission_path_id');

        DB::beginTransaction();
        try {
            foreach ($groupedByPath as $pathId => $pathStudents) {
                $countToAccept = $pathStudents->count();
                if (!$this->checkQuotaAvailable($pathId, $countToAccept)) {
                    $path = AdmissionPath::find($pathId);
                    DB::rollBack();
                    session()->flash('error', 'Verifikasi massal gagal: Kuota jalur ' . $path->nama . ' tidak mencukupi untuk menerima ' . $countToAccept . ' siswa tambahan.');
                    return;
                }
            }

            // If all quotas are fine, proceed to accept
            Student::whereIn('id', $this->selectedStudents)->update(['status_seleksi' => 'accepted']);
            DB::commit();

            session()->flash('success', count($this->selectedStudents) . ' siswa berhasil diverifikasi secara massal.');
            $this->selectedStudents = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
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
            ->withCount(['students as accepted_count' => function ($query) {
                $query->where('status_seleksi', 'accepted');
            }])
            ->get();

        $students = $this->getStudentsQuery()->latest()->paginate(20);

        return view('livewire.panitia.verifikasi-pengumuman', [
            'students' => $students,
            'paths' => $paths,
        ]);
    }
}
