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
    public $replacementFile;
    public $replacingId;
    public bool $hasPermission = true;
    
    // Search properties
    public string $search = '';

    public function mount(Student $student)
    {
        $this->student = $student->load('documents', 'admissionPath');

        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['berkas_siswa'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    public function getAvailableTypesProperty()
    {
        $types = [
            'KK' => 'Kartu Keluarga',
            'Akta' => 'Akta Kelahiran',
            'Ijazah' => 'Ijazah / SKL',
            'Rapor' => 'Rapor',
            'KIP' => 'Kartu PIP/KIP',
            'Pas Foto' => 'Pas Foto',
        ];

        // Tambah Bukti Jarak jika zonasi/ukur jarak digunakan
        if ($this->student->admissionPath?->dasar_seleksi === 'jarak' || $this->student->is_ukur_jarak) {
            $types['bukti_jarak'] = 'Bukti Jarak (Surat Domisili/KK)';
        }

        return $types;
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

        $path = $this->storeCompressedFile($this->newFile, 'student-docs');

        $this->student->documents()->create([
            'jenis_dokumen' => $this->jenisDokumen,
            'file_path' => $path,
        ]);

        $this->newFile = null;
        $this->jenisDokumen = '';
        
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil diunggah.']);
    }

    public function updatedReplacementFile()
    {
        if (!$this->replacingId || !$this->replacementFile) return;

        $this->validate([
            'replacementFile' => 'required|file|max:2048',
        ]);

        $doc = StudentDocument::find($this->replacingId);
        if ($doc && $doc->student_id === $this->student->id) {
            // Delete old file
            if ($doc->file_path) {
                Storage::disk('public')->delete($doc->file_path);
            }

            // Store new file
            $path = $this->storeCompressedFile($this->replacementFile, 'student-docs');
            
            $doc->update([
                'file_path' => $path,
            ]);

            $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil diperbarui.']);
        }

        $this->replacementFile = null;
        $this->replacingId = null;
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

    private function storeCompressedFile($file, $folder)
    {
        $extension = strtolower($file->extension());
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $manager = \Intervention\Image\ImageManager::gd();
                $image = $manager->read($file->getRealPath());
                
                if ($image->width() > 1200) {
                    $image->scale(width: 1200);
                }
                
                $fileName = 'compressed_' . time() . '_' . $file->hashName();
                $path = $folder . '/' . $fileName;
                
                $encoded = $image->toJpeg(75);
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$encoded);
                return $path;
            } catch (\Exception $e) {
                return $file->store($folder, 'public');
            }
        }
        return $file->store($folder, 'public');
    }

    public function getFileSize($path)
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                $bytes = Storage::disk('public')->size($path);
                if ($bytes < 1024) return $bytes . ' B';
                if ($bytes < 1048576) return round($bytes / 1024, 2) . ' KB';
                return round($bytes / 1048576, 2) . ' MB';
            }
        } catch (\Exception $e) {}
        return '-';
    }
}
