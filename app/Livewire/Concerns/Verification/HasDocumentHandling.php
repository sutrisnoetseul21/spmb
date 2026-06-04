<?php

namespace App\Livewire\Concerns\Verification;

use App\Models\Student;

trait HasDocumentHandling
{
    public function deleteStudentDoc(int $docId): void
    {
        $doc = \App\Models\StudentDocument::find($docId);
        if ($doc && $doc->student_id === $this->student->id) {
            if ($doc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
            }
            $doc->delete();
            $this->student->load('documents');
            $this->populateForms();
            session()->flash('step_success', 'Berkas berhasil dihapus.');
        }
    }

    public function replaceStudentDoc(int $docId): void
    {
        if (!$this->replaceFile) return;
        $this->validate(['replaceFile' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480'], [
            'replaceFile.max' => 'Ukuran file maksimal 20MB.',
        ]);
        $doc = \App\Models\StudentDocument::find($docId);
        if ($doc && $doc->student_id === $this->student->id) {
            $subfolder = 'student-docs/' . \Illuminate\Support\Str::slug($this->student->nama_lengkap . ' ' . $this->student->nisn);
            $newPath = $this->storeCompressedFile($this->replaceFile, $subfolder, $this->student, $doc->jenis_dokumen);
            if ($doc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
            }
            $doc->update(['file_path' => $newPath]);
            $this->student->load('documents');
            $this->populateForms();
            $this->replaceFile = null;
            $this->replaceTargetDocId = 0;
            session()->flash('step_success', 'Berkas berhasil diganti.');
        }
    }
}
