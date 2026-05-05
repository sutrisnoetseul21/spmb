<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\StudentDocument;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class ManageStudentFiles extends Component
{
    use WithFileUploads;

    public Student $student;
    public $newFile;
    public $jenisDokumen = '';
    
    // Search properties
    public string $search = '';

    public function mount(Student $student)
    {
        $this->student = $student;
    }

    public function updatingSearch(): void
    {
        // Handled in render via search logic
    }

    public function deleteFile($fileId)
    {
        $file = StudentDocument::find($fileId);
        if ($file && $file->student_id === $this->student->id) {
            if ($file->file_path) {
                Storage::disk('public')->delete($file->file_path);
            }
            $file->delete();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil dihapus.']);
        }
    }

    public function uploadFile()
    {
        $this->validate([
            'newFile' => 'required|file|max:2048', // 2MB
            'jenisDokumen' => 'required|string|max:255',
        ]);

        $path = $this->newFile->store('student-docs', 'public');

        $this->student->documents()->create([
            'jenis_dokumen' => $this->jenisDokumen,
            'file_path' => $path,
        ]);

        $this->newFile = null;
        $this->jenisDokumen = '';
        
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil diunggah.']);
    }

    public function selectStudent($id)
    {
        return redirect()->route('pendaftaran.berkas', $id);
    }

    public function render()
    {
        $searchResults = collect();
        if (strlen($this->search) >= 2) {
            $searchResults = Student::where(function($q) {
                $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                  ->orWhere('no_pendaftaran', 'like', '%' . $this->search . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search . '%');
            })
            ->where('school_info_id', $this->student->school_info_id)
            ->take(5)
            ->get();
        }

        return view('livewire.manage-student-files', [
            'documents' => $this->student->documents()->latest()->get(),
            'searchResults' => $searchResults,
            'search' => $this->search,
        ]);
    }
}
