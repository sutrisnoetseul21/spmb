<?php

namespace App\Livewire\Concerns\Verification;

use App\Models\Student;

trait HasStepNavigation
{
    // =========================================================
    // Simple Navigation (tanpa save)
    // =========================================================

    public function nextStep(): void
    {
        if ($this->currentStep < $this->totalSteps) $this->currentStep++;
        $this->isEditing = ($this->mode !== 'view');
        $this->captureInitialStepData();
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 1) $this->currentStep--;
        $this->isEditing = ($this->mode !== 'view');
        $this->captureInitialStepData();
    }

    public function enableEditing(): void
    {
        if ($this->readonly) return;
        $this->isEditing = true;
    }

    public function cancelEditing(): void
    {
        if ($this->mode === 'edit') {
            $this->redirect(route('daftar-peserta'), navigate: true);
            return;
        }
        $this->student->refresh();
        $this->populateForms();
        $this->isEditing = false;
    }

    // =========================================================
    // Save & Navigate
    // =========================================================

    public function saveAndNext(): void
    {
        $this->validateCurrentStepInputs();

        // Intercept step 1 & 2 jika ada DM link dan ada perubahan field yang terlink
        if (in_array($this->currentStep, [1, 2]) && $this->hasDmLink()) {
            $changedFields = $this->getDmSyncFields($this->currentStep);
            if (!empty($changedFields)) {
                $this->pendingStep        = 'saveAndNext';
                $this->pendingDmSyncFields = $changedFields;
                $this->showDmSyncWarning  = true;
                return;
            }
        }

        // Cek apakah ada perubahan data — tampilkan popup konfirmasi
        $currentData = $this->getStepData($this->currentStep);
        $changes = $this->compareStepData($this->initialStepData, $currentData);

        if (!empty($changes)) {
            $this->pendingStepChanges     = $changes;
            $this->pendingStep            = 'saveAndNext';
            $this->showChangesConfirmModal = true;
            return;
        }

        $this->executeSaveAndNext();
    }

    public function confirmDmSync(): void
    {
        $this->showDmSyncWarning = false;

        // Setelah DM sync dikonfirmasi, cek juga apakah ada perubahan data lain
        $currentData = $this->getStepData($this->currentStep);
        $changes = $this->compareStepData($this->initialStepData, $currentData);

        if (!empty($changes)) {
            $this->pendingStepChanges     = $changes;
            $this->showChangesConfirmModal = true;
            return;
        }

        match ($this->pendingStep) {
            'saveAndNext'  => $this->executeSaveAndNext(),
            'saveLastStep' => $this->executeSaveLastStep(),
            default        => null,
        };
    }

    public function cancelDmSync(): void
    {
        $this->showDmSyncWarning   = false;
        $this->pendingStep         = '';
        $this->pendingDmSyncFields = [];
    }

    private function executeSaveAndNext(): void
    {
        $this->saveCurrentStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            $this->isEditing = ($this->mode !== 'view');
            $this->captureInitialStepData();
        }
    }

    private function executeSaveLastStep(): void
    {
        $this->saveCurrentStep();
        $this->isEditing = ($this->mode !== 'view');
        if ($this->mode === 'edit') {
            session()->flash('success', 'Data pendaftar ' . $this->student->nama_lengkap . ' berhasil diperbarui.');
            $this->redirect(route('daftar-peserta'), navigate: true);
        }
    }

    public function saveLastStep(): void
    {
        $this->validateCurrentStepInputs();

        // Intercept step 1 & 2 jika ada DM link dan ada perubahan
        if (in_array($this->currentStep, [1, 2]) && $this->hasDmLink()) {
            $changedFields = $this->getDmSyncFields($this->currentStep);
            if (!empty($changedFields)) {
                $this->pendingStep        = 'saveLastStep';
                $this->pendingDmSyncFields = $changedFields;
                $this->showDmSyncWarning  = true;
                return;
            }
        }

        // Cek perubahan data — tampilkan popup konfirmasi
        $currentData = $this->getStepData($this->currentStep);
        $changes = $this->compareStepData($this->initialStepData, $currentData);

        if (!empty($changes)) {
            $this->pendingStepChanges     = $changes;
            $this->pendingStep            = 'saveLastStep';
            $this->showChangesConfirmModal = true;
            return;
        }

        $this->executeSaveLastStep();
    }

    public function confirmStepChanges(): void
    {
        // Tutup modal & bersihkan state perubahan
        $this->showChangesConfirmModal = false;
        $this->pendingStepChanges      = [];

        // Simpan data — saveCurrentStep() sudah menangani DB transaction & logging sendiri
        $this->saveCurrentStep();

        // Navigasi setelah simpan
        if ($this->pendingStep === 'saveAndNext') {
            if ($this->currentStep < $this->totalSteps) {
                $this->currentStep++;
                $this->isEditing = ($this->mode !== 'view');
                $this->captureInitialStepData();
            }
        } elseif ($this->pendingStep === 'saveLastStep') {
            $this->isEditing = ($this->mode !== 'view');
            if ($this->mode === 'edit') {
                session()->flash('success', 'Data pendaftar ' . $this->student->nama_lengkap . ' berhasil diperbarui.');
                $this->redirect(route('daftar-peserta'), navigate: true);
            }
        }

        $this->pendingStep = '';
    }

    public function cancelStepChanges(): void
    {
        $this->showChangesConfirmModal = false;
        $this->pendingStepChanges      = [];
        $this->pendingStep             = '';
    }

    // =========================================================
    // Validation per Step
    // =========================================================

    protected function validateCurrentStepInputs(): void
    {
        switch ($this->currentStep) {
            case 1:
                $this->regForm->validate();
                break;
            case 2:
                $this->validate([
                    'personalForm.nama_lengkap' => 'required|string|max:255',
                    'personalForm.nik' => ['required', 'numeric', 'digits:16',
                        function ($a, $v, $fail) {
                            $e = Student::where('nik', $v)
                                ->where('id', '!=', $this->student->id)
                                ->where('academic_year_id', $this->academic_year_id)
                                ->first();
                            if ($e) $fail('NIK sudah terdaftar: ' . $e->no_pendaftaran);
                        }],
                    'personalForm.nisn' => ['required', 'numeric', 'digits:10',
                        function ($a, $v, $fail) {
                            $e = Student::where('nisn', $v)
                                ->where('id', '!=', $this->student->id)
                                ->where('academic_year_id', $this->academic_year_id)
                                ->first();
                            if ($e) $fail('NISN sudah terdaftar: ' . $e->no_pendaftaran);
                        }],
                    'personalForm.jenis_kelamin' => 'required|in:L,P',
                    'personalForm.tanggal_lahir' => 'required|date',
                    'personalForm.no_hp'         => 'required|string',
                ]);
                break;
            case 3:
                $this->addressForm->validate();
                break;
            case 4:
                $this->parentForm->validate();
                break;
            case 5:
                $this->periodicForm->validate();
                break;
            case 6:
            case 7:
                // No strict validation needed
                break;
        }
    }
}
