<?php

namespace App\Livewire\Traits;

use App\Models\Student;
use App\Models\StatusChangeHistory;
use App\Models\DistanceMeasurement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait StudentTableActions
{
    public bool $showDeleteModal = false;
    public bool $showStatusModal = false;
    public $selectedStudentId;
    public string $selectedStatus = '';
    public string $deleteReason = '';
    public bool $confirmDeleteCheck = false;
    public string $statusReason = '';
    public array $statusCheckboxes = [];
    public bool $releaseDistance = true;
    public bool $showForceDeleteModal = false;
    public bool $forceDeleteDistanceRecord = false;

    // Quick Verify Modal
    public bool $showQuickVerifyModal = false;
    public bool $showQuickVerifySuccessModal = false;
    public $quickVerifyFinalStudentId;
    public string $quickVerifyReason = '';
    public bool $quickVerifyConfirm = false;
    public string $quickVerifyNewNumber = '';
    public string $quickVerifyStudentName = '';
    public string $quickVerifyOldNumber = '';
    public string $quickVerifyJalur = '';

    public function canEdit(Student $student): bool
    {
        $user = auth()->user();
        if ($user->hasRole('superadmin')) return true;
        if ($user->hasRole('admin_sekolah')) return true;
        if ($user->dashboard_permissions['berkas_siswa'] ?? false) return true;
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
        return false;
    }

    public function canDelete(Student $student): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) return true;
        if ($user->dashboard_permissions['berkas_siswa'] ?? false) return true;
        if ($user->hasRole('input_peserta') && $student->created_by === $user->id) return true;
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
                if ($this->releaseDistance && $student->distance_measurement_id) {
                    $dm = DistanceMeasurement::find($student->distance_measurement_id);
                    if ($dm) {
                        $dm->update(['is_used' => false]);
                    }
                    $student->update([
                        'distance_measurement_id' => null,
                        'jarak_sekolah_meter' => 0,
                        'is_ukur_jarak' => false,
                        'is_ukur_jarak_used' => false
                    ]);
                }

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
        $this->releaseDistance = true;
        $this->selectedParticipants = [];
        $this->selectAll = false;

        $this->dispatch('notify', ['type' => 'success', 'message' => count($ids) . ' data peserta berhasil dipindahkan ke Sampah.']);
    }

    public function openStatusModal(int $id): void
    {
        $student = Student::find($id);
        if ($student) {
            $this->selectedStudentId = $id;
            $this->selectedStatus = $student->status_seleksi;
            $this->statusReason = '';
            $this->statusCheckboxes = [];
            $this->showStatusModal = true;
        }
    }

    public function updateStatus(): void
    {
        $user = auth()->user();
        $isOfficialAdmin = $user->hasAnyRole(['superadmin', 'admin_sekolah']);
        $hasBerkasPermission = $user->dashboard_permissions['berkas_siswa'] ?? false;

        if (!$isOfficialAdmin && !$hasBerkasPermission) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengubah status peserta.']);
            return;
        }

        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        $oldStatus = $student->status_seleksi;
        $newStatus = $this->selectedStatus;

        // Restriction: Only Admin/Superadmin can move back to Draft if currently in verified states
        if ($newStatus === 'draft' && in_array($oldStatus, ['verified', 'accepted', 'rejected', 'reserve', 'withdrawn'])) {
            if (!$isOfficialAdmin) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin atau Superadmin yang dapat mengembalikan status ke Draft.']);
                return;
            }
        }

        if ($oldStatus === $newStatus) {
            $this->showStatusModal = false;
            return;
        }

        $this->validate([
            'statusReason' => 'required|min:5',
            'statusCheckboxes' => 'required|array|min:1',
        ], [
            'statusReason.required' => 'Alasan perubahan status wajib diisi.',
            'statusReason.min' => 'Alasan minimal 5 karakter.',
            'statusCheckboxes.required' => 'Anda harus menyetujui pernyataan konfirmasi.',
            'statusCheckboxes.min' => 'Anda harus menyetujui pernyataan konfirmasi.',
        ]);

        try {
            DB::beginTransaction();

            $note = "[" . now()->format('d/m/Y H:i') . "] Status diubah dari " . $this->statusLabel($oldStatus) . " ke " . $this->statusLabel($newStatus) . ".\nAlasan: " . $this->statusReason;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $updateData = [
                'status_seleksi' => $newStatus,
                'catatan_verifikasi' => $updatedVerificationNote
            ];

            // Jika dari draft ke verified, berikan nomor pendaftaran panitia
            if ($oldStatus === 'draft' && $newStatus === 'verified') {
                $path = \App\Models\AdmissionPath::find($student->admission_path_id);
                $prefix = $path ? ($path->prefix_panitia ?? '') : '';
                
                $lastStudent = \App\Models\Student::where('academic_year_id', $student->academic_year_id)
                    ->where('no_pendaftaran', 'like', $prefix . '%')
                    ->orderBy('no_pendaftaran', 'desc')
                    ->first();

                $nextNumber = 1;
                if ($lastStudent) {
                    $lastNo = str_replace($prefix, '', $lastStudent->no_pendaftaran);
                    preg_match('/\d+/', $lastNo, $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }

                while (true) {
                    $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!\App\Models\Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                        $updateData['no_pendaftaran'] = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }
            }

            $student->update($updateData);

            StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by_user_id' => auth()->id(),
                'alasan' => $this->statusReason,
            ]);

            DB::commit();

            $this->showStatusModal = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Status peserta berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Gagal memperbarui status: ' . $e->getMessage()]);
        }
    }

    public function verifyParticipant(int $id): void
    {
        $student = Student::find($id);
        if ($student && $student->status_seleksi === 'draft') {
            $updateData = ['status_seleksi' => 'verified'];
            
            // Berikan nomor pendaftaran panitia
            $path = \App\Models\AdmissionPath::find($student->admission_path_id);
            $prefix = $path ? ($path->prefix_panitia ?? '') : '';
            $lastStudent = \App\Models\Student::where('academic_year_id', $student->academic_year_id)
                ->where('no_pendaftaran', 'like', $prefix . '%')
                ->orderBy('no_pendaftaran', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastStudent) {
                $lastNo = str_replace($prefix, '', $lastStudent->no_pendaftaran);
                preg_match('/\d+/', $lastNo, $matches);
                $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
            }

            while (true) {
                $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                if (!\App\Models\Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                    $updateData['no_pendaftaran'] = $candidateNo;
                    break;
                }
                $nextNumber++;
            }

            $student->update($updateData);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Peserta berhasil diverifikasi.']);
        }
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

    public function confirmForceDelete(int $id): void
    {
        $this->selectedStudentId = $id;
        $this->forceDeleteDistanceRecord = false;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteParticipant(): void
    {
        if (!auth()->user()->hasRole('superadmin')) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Superadmin yang dapat menghapus permanen.']);
            return;
        }

        $student = Student::withTrashed()->find($this->selectedStudentId);
        if ($student) {
            if ($student->distance_measurement_id) {
                $dm = DistanceMeasurement::find($student->distance_measurement_id);
                if ($dm) {
                    if ($this->forceDeleteDistanceRecord) {
                        $dm->delete(); // Hapus permanen record jarak
                    } else {
                        $dm->update(['is_used' => false]); // Hanya lepas status
                    }
                }
                
                $student->update([
                    'distance_measurement_id' => null,
                    'jarak_sekolah_meter' => 0,
                    'is_ukur_jarak' => false,
                    'is_ukur_jarak_used' => false
                ]);
            }

            foreach ($student->documents as $doc) {
                if ($doc->file_path) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
                }
            }

            $student->documents()->delete();
            $student->parent()->delete();
            $student->grade()->delete();
            $student->achievements()->delete();
            $student->welfares()->delete();
            $student->statusChangeHistories()->delete();

            $student->forceDelete();
            $this->showForceDeleteModal = false;
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data peserta berhasil dihapus permanen.']);
        }
    }

    /**
     * Open the Quick Verify modal for a draft student.
     * Previews the new panitia registration number that will be assigned.
     */
    public function openQuickVerifyModal(int $id): void
    {
        $student = Student::with('admissionPath')->find($id);
        if (!$student || $student->status_seleksi !== 'draft') {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Siswa tidak ditemukan atau bukan berstatus Draft.']);
            return;
        }

        $this->selectedStudentId = $id;
        $this->quickVerifyReason = '';
        $this->quickVerifyConfirm = false;
        $this->quickVerifyStudentName = $student->nama_lengkap;
        $this->quickVerifyOldNumber = $student->no_pendaftaran;
        $this->quickVerifyJalur = $student->admissionPath?->nama ?? '-';

        // Preview nomor pendaftaran panitia baru
        $prefix = $student->admissionPath?->prefix_panitia ?? '';
        $lastStudent = Student::where('academic_year_id', $student->academic_year_id)
            ->where('no_pendaftaran', 'like', $prefix . '%')
            ->orderBy('no_pendaftaran', 'desc')
            ->first();

        $nextNumber = 1;
        if ($lastStudent) {
            $lastNo = str_replace($prefix, '', $lastStudent->no_pendaftaran);
            preg_match('/\d+/', $lastNo, $matches);
            $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
        }

        // Find next available number
        while (true) {
            $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                $this->quickVerifyNewNumber = $candidateNo;
                break;
            }
            $nextNumber++;
        }

        $this->showQuickVerifyModal = true;
    }

    /**
     * Execute Quick Verify: change draft → verified and assign new registration number.
     * Authorization: only admin_sekolah, superadmin, or users with berkas_siswa permission.
     */
    public function executeQuickVerify(): void
    {
        $user = auth()->user();
        $isOfficialAdmin = $user->hasAnyRole(['superadmin', 'admin_sekolah']);
        $hasBerkasPermission = $user->dashboard_permissions['berkas_siswa'] ?? false;

        if (!$isOfficialAdmin && !$hasBerkasPermission) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk memverifikasi peserta.']);
            return;
        }

        $this->validate([
            'quickVerifyReason' => 'required|min:5',
        ], [
            'quickVerifyReason.required' => 'Alasan/catatan verifikasi wajib diisi.',
            'quickVerifyReason.min' => 'Alasan minimal 5 karakter.',
        ]);

        if (!$this->quickVerifyConfirm) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Harap centang konfirmasi sebelum memproses.']);
            return;
        }

        $student = Student::find($this->selectedStudentId);
        if (!$student || $student->status_seleksi !== 'draft') {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Siswa tidak valid atau sudah bukan Draft.']);
            $this->showQuickVerifyModal = false;
            return;
        }

        try {
            DB::beginTransaction();

            $oldStatus = $student->status_seleksi;
            $path = \App\Models\AdmissionPath::find($student->admission_path_id);
            $prefix = $path ? ($path->prefix_panitia ?? '') : '';

            // Generate nomor pendaftaran panitia dengan row-locking
            $lastStudent = Student::where('academic_year_id', $student->academic_year_id)
                ->where('no_pendaftaran', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderBy('no_pendaftaran', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastStudent) {
                preg_match('/\d+/', str_replace($prefix, '', $lastStudent->no_pendaftaran), $matches);
                $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
            }

            $newNo = '';
            while (true) {
                $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                    $newNo = $candidateNo;
                    break;
                }
                $nextNumber++;
            }

            $note = '[' . now()->format('d/m/Y H:i') . '] Verifikasi Langsung oleh ' . $user->name . ".\nAlasan: " . $this->quickVerifyReason;
            $updatedNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $student->update([
                'status_seleksi' => 'verified',
                'no_pendaftaran' => $newNo,
                'catatan_verifikasi' => $updatedNote,
            ]);

            StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $oldStatus,
                'new_status' => 'verified',
                'changed_by_user_id' => auth()->id(),
                'alasan' => 'Verifikasi Langsung: ' . $this->quickVerifyReason,
            ]);

            DB::commit();

            $this->showQuickVerifyModal = false;
            $this->quickVerifyReason = '';
            $this->quickVerifyConfirm = false;
            
            // Tampilkan success popup
            $this->quickVerifyFinalStudentId = $student->id;
            $this->quickVerifyNewNumber = $newNo;
            $this->showQuickVerifySuccessModal = true;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Gagal memverifikasi: ' . $e->getMessage()]);
        }
    }
}
