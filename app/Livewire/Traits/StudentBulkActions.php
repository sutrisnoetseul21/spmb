<?php

namespace App\Livewire\Traits;

use App\Models\Student;

trait StudentBulkActions
{
    public array $selectedParticipants = [];
    public bool $selectAll = false;

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedParticipants = $this->getParticipantsQuery()
                ->paginate($this->perPage)
                ->pluck('id')
                ->map(fn($id) => (string)$id)
                ->toArray();
        } else {
            $this->selectedParticipants = [];
        }
    }

    public function updatedSelectedParticipants(): void
    {
        $this->selectAll = false;
    }

    public function bulkDelete(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat melakukan hapus massal.']);
            return;
        }

        if (empty($this->selectedParticipants)) return;
        
        $this->selectedStudentId = $this->selectedParticipants;
        $this->deleteReason = '';
        $this->confirmDeleteCheck = false;
        $this->showDeleteModal = true;
    }

    public function bulkVerify(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat melakukan verifikasi massal.']);
            return;
        }

        if (empty($this->selectedParticipants)) return;

        $count = 0;
        foreach ($this->selectedParticipants as $id) {
            $student = Student::find($id);
            if ($student && $student->status_seleksi === 'draft') {
                $path = \App\Models\AdmissionPath::find($student->admission_path_id);
                $prefix = $path ? ($path->prefix_panitia ?? '') : '';
                $updateData = ['status_seleksi' => 'verified'];
                
                // Cari nomor terakhir untuk setiap siswa (agar urut)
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

                while (true) {
                    $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                        $updateData['no_pendaftaran'] = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }

                $student->update($updateData);
                $count++;
            }
        }

        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => "$count peserta berhasil diverifikasi."]);
    }
}
