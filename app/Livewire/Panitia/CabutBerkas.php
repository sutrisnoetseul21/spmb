<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class CabutBerkas extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $viewMode = 'active'; // active | withdrawn

    // Modal state for Withdrawal
    public $showWithdrawModal = false;
    public $selectedStudentId;
    public $reason = '';
    public $confirmation = false;

    // Modal state for Restoration
    public $showRestoreModal = false;
    public $agreement = false;
    public bool $hasPermission = true;

    // Success Modal state
    public $showSuccessModal = false;
    public $savedStudentId;

    protected $updatesQueryString = ['search', 'viewMode'];

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['cabut_berkas'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingViewMode()
    {
        $this->resetPage();
        $this->search = '';
    }

    public function openWithdrawModal($studentId)
    {
        $this->selectedStudentId = $studentId;
        $this->reason = '';
        $this->confirmation = false;
        $this->showWithdrawModal = true;
    }

    public function openRestoreModal($studentId)
    {
        $this->selectedStudentId = $studentId;
        $this->showRestoreModal = true;
    }

    public function closeModals()
    {
        $this->showWithdrawModal = false;
        $this->showRestoreModal = false;
    }

    public function getSelectedStudentProperty()
    {
        return Student::find($this->selectedStudentId);
    }

    public function executeWithdrawal()
    {
        $this->validate([
            'reason' => 'required|min:10',
            'confirmation' => 'accepted',
        ], [
            'reason.required' => 'Alasan pencabutan wajib diisi.',
            'reason.min' => 'Alasan pencabutan minimal 10 karakter.',
            'confirmation.accepted' => 'Persetujuan wajib dicentang.',
        ]);

        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        try {
            DB::beginTransaction();
            $oldStatus = $student->status_seleksi;

            $note = "Pencabutan berkas pada " . now()->format('d/m/Y H:i') . ".\nAlasan: " . $this->reason . "\nOleh: " . auth()->user()->name;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Cabut Berkas. Alasan: " . $this->reason;
            
            $student->update([
                'status_seleksi' => 'withdrawn',
                'alasan_cabut_berkas' => $this->reason,
                'catatan_verifikasi' => $updatedVerificationNote,
                'edit_log' => trim(ltrim(($student->edit_log ?? '') . "\n" . $logEntry)),
            ]);

            \App\Models\StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus,
                'new_status' => 'withdrawn',
                'changed_by_user_id' => auth()->id(),
                'alasan' => 'Pencabutan Berkas: ' . $this->reason,
            ]);

            DB::commit();

            $this->savedStudentId = $student->id;
            $this->showSuccessModal = true;
            $this->closeModals();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', "Gagal mencabut berkas: " . $e->getMessage());
        }
    }

    public function executeRestoration()
    {
        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        try {
            DB::beginTransaction();
            $oldStatus = $student->status_seleksi;

            $note = "Pencabutan berkas DIBATALKAN (Dipulihkan) pada " . now()->format('d/m/Y H:i') . ".\nOleh: " . auth()->user()->name;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Pemulihan Berkas (Batal Cabut)";

            $student->update([
                'status_seleksi' => 'verified', // Default back to verified
                'alasan_cabut_berkas' => null,
                'catatan_verifikasi' => $updatedVerificationNote,
                'edit_log' => trim(ltrim(($student->edit_log ?? '') . "\n" . $logEntry)),
            ]);

            \App\Models\StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus,
                'new_status' => 'verified',
                'changed_by_user_id' => auth()->id(),
                'alasan' => 'Pemulihan Berkas (Batal Cabut)',
            ]);

            DB::commit();

            session()->flash('success', "Pendaftaran {$student->nama_lengkap} berhasil dipulihkan.");
            $this->closeModals();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', "Gagal memulihkan berkas: " . $e->getMessage());
        }
    }

    public function resetCabutBerkas()
    {
        $this->showSuccessModal = false;
    }

    public function render()
    {
        $user = auth()->user();
        
        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $query = Student::query()
            ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->when(strlen(trim($this->search)) >= 3, function($q) use ($likeOperator) {
                $q->where(function($sub) use ($likeOperator) {
                    $sub->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('no_pendaftaran', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('nisn', $likeOperator, '%' . $this->search . '%');
                });
            })
            ->with(['admissionPath']);

        if ($this->viewMode === 'active') {
            $query->where('status_seleksi', '!=', 'withdrawn');
        } else {
            $query->where('status_seleksi', 'withdrawn');
        }

        $students = $query->orderBy($this->viewMode === 'active' ? 'nama_lengkap' : 'updated_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.panitia.cabut-berkas', [
            'students' => $students
        ]);
    }
}
