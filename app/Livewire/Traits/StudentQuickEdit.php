<?php

namespace App\Livewire\Traits;

use App\Models\Student;

trait StudentQuickEdit
{
    public bool $showQuickEdit = false;
    public string $editSection = ''; // identitas, nilai, alamat
    public $editData = [];

    public function openQuickEdit(int $id, string $section): void
    {
        $student = Student::with(['grade'])->find($id);
        if (!$student) return;

        $this->selectedStudentId = $id;
        $this->editSection = $section;
        
        if ($section === 'identitas') {
            $this->editData = [
                'nama_lengkap' => $student->nama_lengkap,
                'nisn' => $student->nisn,
                'nik' => $student->nik,
                'no_hp' => $student->no_hp,
            ];
        } elseif ($section === 'nilai') {
            $grade = $student->grade;
            $this->editData = [
                'rata_rata_rapor' => $grade?->rata_rata_rapor ?? 0,
                'nilai_tka_mtk' => $grade?->nilai_tka_mtk ?? 0,
                'nilai_tka_bindo' => $grade?->nilai_tka_bindo ?? 0,
                'skor_akhir' => $grade?->skor_akhir ?? 0,
            ];
        }

        $this->showQuickEdit = true;
    }

    public function saveQuickEdit(): void
    {
        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        if ($this->editSection === 'identitas') {
            $student->update([
                'nama_lengkap' => $this->editData['nama_lengkap'],
                'nisn' => $this->editData['nisn'],
                'nik' => $this->editData['nik'],
                'no_hp' => $this->editData['no_hp'],
            ]);
        } elseif ($this->editSection === 'nilai') {
            $student->grade()->updateOrCreate(
                ['student_id' => $student->id],
                [
                    'rata_rata_rapor' => $this->editData['rata_rata_rapor'],
                    'nilai_tka_mtk' => $this->editData['nilai_tka_mtk'],
                    'nilai_tka_bindo' => $this->editData['nilai_tka_bindo'],
                ]
            );
        }

        $this->showQuickEdit = false;
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Data berhasil diperbarui.']);
    }
}
