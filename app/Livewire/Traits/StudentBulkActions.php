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
                $student->update(['status_seleksi' => 'verified']);
                $count++;
            }
        }

        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => "$count peserta berhasil diverifikasi."]);
    }
}
