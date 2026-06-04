<?php

namespace App\Livewire\Concerns\Verification;

use App\Models\Student;
use App\Models\DistanceMeasurement;
use App\Models\StatusChangeHistory;
use Illuminate\Support\Facades\DB;

trait HasVerificationProcess
{
    public function confirmVerification(): void
    {
        $this->verificationStatus    = 'verified';
        $this->verificationReason    = '';
        $this->verificationCheckboxes = [];

        // Cek apakah nomor pendaftaran siswa adalah nomor mandiri (bukan panitia)
        $this->isMandiriNumber = !str_starts_with($this->student->no_pendaftaran, $this->autoNumberPrefix);

        if ($this->isMandiriNumber) {
            $this->changeToPanitiaNumber = true;
            $this->generateNewPanitiaNumber();
        } else {
            $this->changeToPanitiaNumber = false;
            $this->newPanitiaNumber      = '';
        }

        $this->showVerificationModal = true;
    }

    public function processVerification(): void
    {
        $this->validate([
            'verificationStatus'    => 'required|in:verified,draft',
            'verificationCheckboxes' => 'required|array|min:1',
        ], [
            'verificationCheckboxes.required' => 'Harap centang konfirmasi sebelum memproses.',
            'verificationCheckboxes.min'      => 'Harap centang konfirmasi sebelum memproses.',
        ]);

        if ($this->verificationStatus === 'verified' && $this->isMandiriNumber && $this->changeToPanitiaNumber && !$this->isAutoNumbering) {
            $this->validate([
                'newPanitiaNumber' => 'required|string|unique:students,no_pendaftaran,' . $this->student->id . ',id,academic_year_id,' . $this->academic_year_id,
            ], [
                'newPanitiaNumber.required' => 'Nomor pendaftaran panitia manual harus diisi.',
                'newPanitiaNumber.unique'   => 'Nomor pendaftaran ini sudah digunakan.',
            ]);
        }

        $oldStatus = $this->student->status_seleksi;

        DB::transaction(function () use ($oldStatus) {
            $updateData = ['status_seleksi' => $this->verificationStatus];

            if ($this->verificationStatus === 'verified' && $this->isMandiriNumber && $this->changeToPanitiaNumber) {
                if ($this->isAutoNumbering) {
                    // SECURE: Strict row-locking inside transaction to prevent duplicates
                    $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                        ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')
                        ->lockForUpdate()
                        ->orderBy('no_pendaftaran', 'desc')
                        ->first();

                    $nextNumber = 1;
                    if ($lastStudent) {
                        preg_match('/\d+/', str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran), $matches);
                        $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                    }
                    while (true) {
                        $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                        if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->exists()) {
                            $updateData['no_pendaftaran'] = $candidateNo;
                            $this->newPanitiaNumber = $candidateNo;
                            break;
                        }
                        $nextNumber++;
                    }
                } else {
                    $updateData['no_pendaftaran'] = $this->newPanitiaNumber;
                }
            }

            $this->student->update($updateData);

            // Auto-sync ke distance_measurements jika ada DM link
            if ($this->student->distance_measurement_id) {
                $dm = DistanceMeasurement::find($this->student->distance_measurement_id);
                if ($dm) {
                    $dmChanges = [];
                    if ($dm->nama_lengkap !== $this->student->nama_lengkap)
                        $dmChanges[] = 'Nama: ' . $dm->nama_lengkap . ' → ' . $this->student->nama_lengkap;
                    if ($dm->nik !== $this->student->nik)
                        $dmChanges[] = 'NIK: ' . ($dm->nik ?: '-') . ' → ' . ($this->student->nik ?: '-');
                    if ($dm->nisn !== $this->student->nisn)
                        $dmChanges[] = 'NISN: ' . ($dm->nisn ?: '-') . ' → ' . ($this->student->nisn ?: '-');
                    if ((int)$dm->school_of_origin_id !== (int)$this->student->school_of_origin_id)
                        $dmChanges[] = 'Sekolah Asal: ' . ($dm->schoolOfOrigin?->nama ?? '-') . ' → ' . ($this->student->schoolOfOrigin?->nama ?? '-');

                    if (!empty($dmChanges)) {
                        $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                            . auth()->user()->name
                            . ' (verifikasi): ' . implode('; ', $dmChanges);
                        $dm->update([
                            'nama_lengkap'        => $this->student->nama_lengkap,
                            'nik'                 => $this->student->nik,
                            'nisn'                => $this->student->nisn,
                            'school_of_origin_id' => $this->student->school_of_origin_id,
                            'keterangan'          => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                        ]);
                        $this->appendStudentEditLog($this->student, 0, array_merge(['Sync Data Ukur Jarak'], $dmChanges));
                    }
                }
            }

            StatusChangeHistory::create([
                'student_id'         => $this->student->id,
                'old_status'         => $oldStatus,
                'new_status'         => $this->verificationStatus,
                'changed_by_user_id' => auth()->id(),
                'alasan'             => $this->verificationReason ?: ($this->verificationStatus === 'verified'
                    ? 'Terverifikasi oleh Panitia'
                    : 'Dikembalikan ke Draft oleh Panitia'),
            ]);
        });

        $this->showVerificationModal = false;

        if ($this->verificationStatus === 'verified') {
            $this->showSuccessVerificationModal = true;
        } else {
            session()->flash('success', 'Status pendaftar ' . $this->student->nama_lengkap . ' berhasil diperbarui.');
            $this->redirect(route('daftar-peserta'), navigate: true);
        }
    }

    public function generateNewPanitiaNumber(): void
    {
        if ($this->isAutoNumbering) {
            $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')
                ->orderBy('no_pendaftaran', 'desc')
                ->first();
            $nextNumber = 1;
            if ($lastStudent) {
                preg_match('/\d+/', str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran), $matches);
                $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
            }
            while (true) {
                $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->exists()) {
                    $this->newPanitiaNumber = $candidateNo;
                    break;
                }
                $nextNumber++;
            }
        } else {
            if (empty($this->newPanitiaNumber)) {
                $this->newPanitiaNumber = '';
            }
        }
    }
}
