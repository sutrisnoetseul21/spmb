<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\PathChangeHistory;
use App\Models\AcademicYear;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class PindahJalur extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    // Modal state
    public $showModal = false;
    public $selectedStudentId;
    public $targetPathId;
    public $reason = '';
    public $confirmation = false;
    public $agreement = false;
    public bool $hasPermission = true;

    // Success Modal state
    public $showSuccessModal = false;
    public $savedHistoryId;

    protected $updatesQueryString = ['search'];

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['pindah_jalur'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openMoveModal($studentId)
    {
        $this->selectedStudentId = $studentId;
        $this->targetPathId = '';
        $this->reason = '';
        $this->confirmation = false;
        $this->agreement = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function getSelectedStudentProperty()
    {
        return Student::find($this->selectedStudentId);
    }

    public function getAvailablePathsProperty()
    {
        $student = $this->selectedStudent;
        if (!$student) return collect();

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        return AdmissionPath::where('status', true)
            ->where('school_info_id', $student->school_info_id)
            ->where('id', '!=', $student->admission_path_id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();
    }

    public function save()
    {
        $this->validate([
            'targetPathId' => 'required',
            'reason' => 'required|min:5',
            'confirmation' => 'accepted',
            'agreement' => 'accepted',
        ], [
            'targetPathId.required' => 'Pilih jalur tujuan.',
            'reason.required' => 'Alasan pindah jalur wajib diisi.',
            'reason.min' => 'Alasan minimal 5 karakter.',
            'confirmation.accepted' => 'Konfirmasi perpindahan wajib dicentang.',
            'agreement.accepted' => 'Persetujuan anak wajib dicentang.',
        ]);

        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        try {
            DB::beginTransaction();

            $oldPathId = $student->admission_path_id;
            $oldPathName = $student->admissionPath?->nama ?? '-';
            $newPath = AdmissionPath::find($this->targetPathId);
            $newPathName = $newPath?->nama ?? '-';

            $note = "Pindah jalur dari {$oldPathName} ke {$newPathName} pada " . now()->format('d/m/Y H:i') . ".\nAlasan: " . $this->reason;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $student->update([
                'admission_path_id' => $this->targetPathId,
                'catatan_verifikasi' => $updatedVerificationNote,
            ]);

            $history = PathChangeHistory::create([
                'student_id' => $student->id,
                'old_path_id' => $oldPathId,
                'new_path_id' => $this->targetPathId,
                'changed_by_user_id' => auth()->id(),
                'alasan' => $this->reason,
            ]);

            DB::commit();

            $this->savedHistoryId = $history->id;
            $this->showSuccessModal = true;
            $this->closeModal();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', "Gagal memindahkan jalur: " . $e->getMessage());
        }
    }

    public function resetPindahJalur()
    {
        $this->showSuccessModal = false;
    }

    public function render()
    {
        $user = auth()->user();
        
        $students = Student::query()
            ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
            ->when($user->school_info_id, fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->when($this->search, function($q) {
                $q->where(function($sub) {
                    $sub->where('nama_lengkap', 'like', '%' . $this->search . '%')
                       ->orWhere('no_pendaftaran', 'like', '%' . $this->search . '%')
                       ->orWhere('nisn', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['admissionPath', 'schoolOfOrigin'])
            ->orderBy('nama_lengkap')
            ->paginate($this->perPage, ['*'], 'studentPage');

        $histories = PathChangeHistory::query()
            ->whereHas('student', function($q) use ($user) {
                if ($user->school_info_id) {
                    $q->where('school_info_id', $user->school_info_id);
                }
            })
            ->with(['student', 'oldPath', 'newPath', 'user'])
            ->latest()
            ->paginate(5, ['*'], 'historyPage');

        return view('livewire.panitia.pindah-jalur', [
            'students' => $students,
            'histories' => $histories
        ]);
    }
}
