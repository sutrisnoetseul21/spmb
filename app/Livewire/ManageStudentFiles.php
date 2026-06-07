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
            'Hasil TKA' => 'Hasil TKA (Tes Kemampuan Akademik)',
            'KIP' => 'Kartu PIP/KIP',
            'Pas Foto' => 'Pas Foto 3x4',
        ];

        // Tambah Piagam Prestasi dinamis (hanya jika ada data prestasi anak)
        $achievementCount = $this->student->achievements()->count();
        if ($achievementCount > 0) {
            for ($i = 1; $i <= $achievementCount; $i++) {
                $types['Piagam Prestasi ' . $i] = 'Piagam Prestasi ' . $i;
            }
        }

        // Tambah Bukti Jarak jika ukur jarak digunakan
        if ($this->student->admissionPath?->dasar_seleksi === 'jarak' || $this->student->is_ukur_jarak) {
            $types['Bukti Jarak (Surat Domisili/KK)'] = 'Bukti Jarak (Surat Domisili/KK)';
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

            \App\Models\StatusChangeHistory::create([
                'student_id' => $this->student->id,
                'old_status' => $this->student->status_seleksi,
                'new_status' => $this->student->status_seleksi,
                'changed_by_user_id' => auth()->id(),
                'alasan' => 'Menghapus dokumen: ' . $file->jenis_dokumen,
            ]);

            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Menghapus dokumen " . $file->jenis_dokumen;
            $this->student->update([
                'edit_log' => trim(ltrim(($this->student->edit_log ?? '') . "\n" . $logEntry)),
            ]);

            $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil dihapus.']);
        }
    }

    public function uploadFile()
    {
        $this->validate([
            'newFile' => 'required|file|max:20480', // 20MB
            'jenisDokumen' => 'required|string|max:255',
        ]);

        $path = $this->storeCompressedFile($this->newFile, $this->jenisDokumen);

        $this->student->documents()->create([
            'jenis_dokumen' => $this->jenisDokumen,
            'file_path' => $path,
        ]);

        \App\Models\StatusChangeHistory::create([
            'student_id' => $this->student->id,
            'old_status' => $this->student->status_seleksi,
            'new_status' => $this->student->status_seleksi,
            'changed_by_user_id' => auth()->id(),
            'alasan' => 'Mengunggah dokumen baru: ' . $this->jenisDokumen,
        ]);

        $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Mengunggah dokumen baru " . $this->jenisDokumen;
        $this->student->update([
            'edit_log' => trim(ltrim(($this->student->edit_log ?? '') . "\n" . $logEntry)),
        ]);

        $this->newFile = null;
        $this->jenisDokumen = '';
        
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Berkas berhasil diunggah.']);
    }

    public function updatedReplacementFile()
    {
        if (!$this->replacingId || !$this->replacementFile) return;

        $this->validate([
            'replacementFile' => 'required|file|max:20480',
        ]);

        $doc = StudentDocument::find($this->replacingId);
        if ($doc && $doc->student_id === $this->student->id) {
            // Delete old file
            if ($doc->file_path) {
                Storage::disk('public')->delete($doc->file_path);
            }

            // Store new file
            $path = $this->storeCompressedFile($this->replacementFile, $doc->jenis_dokumen);
            
            $doc->update([
                'file_path' => $path,
            ]);

            \App\Models\StatusChangeHistory::create([
                'student_id' => $this->student->id,
                'old_status' => $this->student->status_seleksi,
                'new_status' => $this->student->status_seleksi,
                'changed_by_user_id' => auth()->id(),
                'alasan' => 'Memperbarui dokumen: ' . $doc->jenis_dokumen,
            ]);

            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Memperbarui dokumen " . $doc->jenis_dokumen;
            $this->student->update([
                'edit_log' => trim(ltrim(($this->student->edit_log ?? '') . "\n" . $logEntry)),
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
            $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $searchResults = Student::where(function($q) use ($likeOperator) {
                $q->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                  ->orWhere('no_pendaftaran', $likeOperator, '%' . $this->search . '%')
                  ->orWhere('nisn', $likeOperator, '%' . $this->search . '%');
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

    private function storeCompressedFile($file, $type = 'berkas')
    {
        // Folder name: [nama_lengkap]_[nisn]
        $subfolder = \Illuminate\Support\Str::slug($this->student->nama_lengkap . ' ' . $this->student->nisn);
        $folder = 'student-docs/' . $subfolder;

        $extension = strtolower($file->extension());
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $manager = \Intervention\Image\ImageManager::gd();
                $image = $manager->read($file->getRealPath());
                
                $cleanJenis = \Illuminate\Support\Str::slug($type ?: 'berkas');
                $firstName = \Illuminate\Support\Str::slug(explode(' ', $this->student->nama_lengkap)[0]);
                $fileName = $cleanJenis . '-' . $firstName . '-' . $this->student->nisn . '-' . time() . '.jpg';
                $path = $folder . '/' . $fileName;
                
                $encoded = $image->toJpeg(75);
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$encoded);
                return $path;
            } catch (\Exception $e) {
                $cleanJenis = \Illuminate\Support\Str::slug($type ?: 'berkas');
                $firstName = \Illuminate\Support\Str::slug(explode(' ', $this->student->nama_lengkap)[0]);
                $fileName = $cleanJenis . '-' . $firstName . '-' . $this->student->nisn . '-' . time() . '.' . $file->getClientOriginalExtension();
                return $file->storeAs($folder, $fileName, 'public');
            }
        }
        $cleanJenis = \Illuminate\Support\Str::slug($type ?: 'berkas');
        $firstName = \Illuminate\Support\Str::slug(explode(' ', $this->student->nama_lengkap)[0]);
        $fileName = $cleanJenis . '-' . $firstName . '-' . $this->student->nisn . '-' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folder, $fileName, 'public');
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
