<?php

namespace App\Livewire\Traits;

use App\Models\Student;
use App\Models\DistanceMeasurement;

trait StudentDistanceManagement
{
    public bool $showLinkModal = false;
    public string $linkSearch = '';
    public $selectedMeasurementId = null;

    public function unlinkDistance(int $id): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin/Superadmin yang dapat melepas link jarak.']);
            return;
        }

        $student = Student::find($id);
        if ($student && $student->distance_measurement_id) {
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

            $this->dispatch('notify', ['type' => 'success', 'message' => 'Link ukur jarak berhasil dilepaskan.']);
        }
    }

    public function openLinkModal(int $studentId): void
    {
        $this->selectedStudentId = $studentId;
        $student = Student::find($studentId);
        if ($student) {
            $this->linkSearch = $student->nama_lengkap;
            $this->selectedMeasurementId = null;
            $this->showLinkModal = true;
        }
    }

    public function linkDistance(int $measurementId): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin yang dapat memasang link jarak.']);
            return;
        }

        $student = Student::find($this->selectedStudentId);
        $dm = DistanceMeasurement::find($measurementId);

        if ($student && $dm) {
            if ($dm->is_used) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Data ukur jarak ini sudah digunakan oleh siswa lain.']);
                return;
            }

            // TRIPLE CHECK Logika 4 Komponen (Nama, NIK, NISN, Sekolah Asal)
            $isMismatch = (strtoupper(trim($student->nama_lengkap)) !== strtoupper(trim($dm->nama_lengkap))) || 
                          (trim($student->nik) !== trim($dm->nik)) || 
                          (trim($student->nisn) !== trim($dm->nisn)) ||
                          ((int)$student->school_of_origin_id !== (int)$dm->school_of_origin_id);

            if ($isMismatch) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Data TIDAK COCOK! Nama, NIK, NISN, dan Asal Sekolah harus sama persis antara data pendaftar dan data ukur jarak.']);
                return;
            }

            if ($student->distance_measurement_id) {
                $oldDm = DistanceMeasurement::find($student->distance_measurement_id);
                if ($oldDm) $oldDm->update(['is_used' => false]);
            }

            $student->update([
                'distance_measurement_id' => $dm->id,
                'jarak_sekolah_meter' => $dm->jarak_meter,
                'is_ukur_jarak' => true,
                'is_ukur_jarak_used' => true
            ]);

            $dm->update(['is_used' => true]);

            $this->showLinkModal = false;
            $this->dispatch('notify', [
                'type' => 'success', 
                'message' => 'DATA COCOK! Link ukur jarak berhasil dipasang dengan keyakinan penuh.'
            ]);
        }
    }

    public function getAvailableMeasurementsProperty()
    {
        if (!$this->showLinkModal) return collect();

        return DistanceMeasurement::where('is_used', false)
            ->where(function($query) {
                $query->where('nama_lengkap', 'like', '%' . $this->linkSearch . '%')
                    ->orWhere('nik', 'like', '%' . $this->linkSearch . '%')
                    ->orWhere('nisn', 'like', '%' . $this->linkSearch . '%');
            })
            ->latest()
            ->limit(10)
            ->get();
    }
}
