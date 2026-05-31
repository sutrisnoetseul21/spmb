<?php

namespace App\Livewire\Traits;

use App\Models\Student;

trait StudentTableConfiguration
{
    public array $visibleColumns = [
        'no_pendaftaran' => true,
        'nama_lengkap' => true,
        'asal_sekolah' => true,
        'jalur' => true,
        'jarak_nilai' => true,
        'status' => true,
        'penginput' => true,
    ];

    public string $currentTab = 'verified'; // verified, draft, deleted
    public string $sortField = 'nama_lengkap';
    public string $sortDirection = 'asc';

    public function toggleColumn(string $column): void
    {
        $this->visibleColumns[$column] = !$this->visibleColumns[$column];
        session(['participant_list_columns' => $this->visibleColumns]);
    }

    public function setTab(string $tab): void
    {
        $this->currentTab = $tab;
        $this->selectedParticipants = [];
        $this->selectAll = false;
        $this->statusFilter = ''; // Reset status filter when changing tab
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
            return;
        }

        $this->sortField = $field;
        $this->sortDirection = $field === 'created_at' ? 'desc' : 'asc';
        $this->resetPage();
    }

    public function statusLabel(string $state): string
    {
        return match ($state) {
            'draft' => 'Draft',
            'verified' => 'Verifikasi',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'reserve' => 'Cadangan',
            'withdrawn' => 'Cabut Berkas',
            default => ucfirst(str_replace('_', ' ', $state)),
        };
    }

    public function statusClass(string $state): string
    {
        return match ($state) {
            'draft' => 'participant-badge--draft',
            'verified' => 'participant-badge--verified',
            'accepted' => 'participant-badge--accepted',
            'rejected' => 'participant-badge--rejected',
            'reserve' => 'participant-badge--reserve',
            'withdrawn' => 'participant-badge--withdrawn',
            default => 'participant-badge--draft',
        };
    }
}
