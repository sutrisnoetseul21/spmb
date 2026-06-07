<?php

namespace App\Livewire\Panitia;

use App\Models\Student;
use App\Models\AdmissionPath;
use App\Models\PathChangeHistory;
use App\Models\AcademicYear;
use App\Models\DistanceMeasurement;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;

class PindahJalur extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $perPage = 10;
    
    // Modal state
    public $showModal = false;
    public $selectedStudentId;
    public $targetPathId;
    public $reason = '';
    public $confirmation = false;
    public $agreement = false;
    public bool $hasPermission = true;

    // Distance Measurement states
    public $inputDistanceMode = ''; // 'manual'
    public $autoMatchedDistanceId = null;
    public $autoMatchedDistanceCode = '';
    public $partialMatchWarning = '';
    
    public $temp_jarak_meter = null;
    public $temp_bukti_jarak = null;

    // Success Modal state
    public $showSuccessModal = false;
    public $savedHistoryId;

    protected $queryString = ['search'];

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['pindah_jalur'] ?? false)) {
                $this->hasPermission = false;
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openMoveModal($studentId)
    {
        $this->selectedStudentId = $studentId;
        $this->targetPathId = '';
        $this->reason = '';
        $this->confirmation = false;
        $this->agreement = false;
        
        $this->inputDistanceMode = '';
        $this->autoMatchedDistanceId = null;
        $this->autoMatchedDistanceCode = '';
        $this->partialMatchWarning = '';
        
        $this->temp_jarak_meter = null;
        $this->temp_bukti_jarak = null;
        
        $this->showModal = true;
    }

    public function updatedTargetPathId($value)
    {
        $this->checkDistanceData($value);
    }

    public function checkDistanceData($targetPathId)
    {
        $this->autoMatchedDistanceId = null;
        $this->autoMatchedDistanceCode = '';
        $this->partialMatchWarning = '';
        $this->inputDistanceMode = '';

        if (!$targetPathId) return;

        $student = $this->selectedStudent;
        if (!$student) return;

        $newPath = AdmissionPath::find($targetPathId);
        if (!$newPath || $newPath->dasar_seleksi !== 'jarak' || $student->distance_measurement_id) {
            return;
        }

        // Auto-Scan based on NIK or NISN
        $matches = DistanceMeasurement::where('academic_year_id', $student->academic_year_id)
            ->where('is_used', false)
            ->where(function($q) use ($student) {
                if (!empty($student->nik)) {
                    $q->orWhere('nik', $student->nik);
                }
                if (!empty($student->nisn)) {
                    $q->orWhere('nisn', $student->nisn);
                }
            })
            ->get();

        if ($matches->isEmpty()) {
            $this->inputDistanceMode = 'manual';
            return;
        }

        // Cari perfect match
        $perfectMatch = $matches->first(function($m) use ($student) {
            return strtolower(trim($m->nama_lengkap)) === strtolower(trim($student->nama_lengkap)) &&
                   $m->school_of_origin_id === $student->school_of_origin_id;
        });

        if ($perfectMatch) {
            $this->autoMatchedDistanceId = $perfectMatch->id;
            $this->autoMatchedDistanceCode = $perfectMatch->registration_code;
        } else {
            // Partial match
            $partial = $matches->first();
            $this->partialMatchWarning = "Peringatan: Ditemukan data ukur jarak dengan NIK/NISN yang cocok (Kode: {$partial->registration_code}), tetapi Nama/Asal Sekolah berbeda (terdaftar dengan nama: {$partial->nama_lengkap}). Harap input manual data jarak di bawah ini.";
            $this->inputDistanceMode = 'manual';
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function getSelectedStudentProperty()
    {
        if (!$this->selectedStudentId) return null;
        return Student::find($this->selectedStudentId);
    }

    public function getAvailablePathsProperty()
    {
        $student = $this->selectedStudent;
        if (!$student) return collect();

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        return AdmissionPath::query()
            ->when(!empty($student->school_info_id), fn($q) => $q->where('school_info_id', $student->school_info_id))
            ->when(!empty($student->admission_path_id), fn($q) => $q->where('id', '!=', $student->admission_path_id))
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();
    }

    public function save()
    {
        $this->validate([
            'targetPathId' => 'required',
            'reason' => 'required|min:5',
            'confirmation' => 'accepted',
            'agreement' => 'accepted',
        ], [
            'targetPathId.required' => 'Pilih jalur tujuan.',
            'reason.required' => 'Alasan pindah jalur wajib diisi.',
            'reason.min' => 'Alasan minimal 5 karakter.',
            'confirmation.accepted' => 'Konfirmasi perpindahan wajib dicentang.',
            'agreement.accepted' => 'Persetujuan anak wajib dicentang.',
        ]);

        $student = Student::find($this->selectedStudentId);
        if (!$student) return;

        $newPath = AdmissionPath::find($this->targetPathId);
        if (!$newPath) return;

        // Validasi Jarak jika jalur tujuan berbasis Jarak dan siswa belum punya ID Jarak
        if ($newPath->dasar_seleksi === 'jarak' && !$student->distance_measurement_id) {
            if (!$this->autoMatchedDistanceId && $this->inputDistanceMode !== 'manual') {
                $this->addError('inputDistanceMode', 'Harap isi data jarak secara manual.');
                return;
            }

            if (!$this->autoMatchedDistanceId && $this->inputDistanceMode === 'manual') {
                $this->validate([
                    'temp_jarak_meter' => 'required|numeric|min:1',
                    'temp_bukti_jarak' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                ], [
                    'temp_jarak_meter.required' => 'Jarak wajib diisi.',
                    'temp_jarak_meter.numeric' => 'Jarak harus berupa angka.',
                ]);
            }
        }

        try {
            DB::beginTransaction();

            $oldPathId = $student->admission_path_id;
            $oldPathName = $student->admissionPath?->nama ?? '-';
            $newPathName = $newPath->nama;

            // Handle Distance Logic
            $finalDistanceId = $student->distance_measurement_id;
            
            if ($newPath->dasar_seleksi === 'jarak' && !$finalDistanceId) {
                $timestamp = now()->format('d/m/Y H:i:s');
                $userName = auth()->user()->name ?? 'Panitia';
                
                if ($this->autoMatchedDistanceId) {
                    $finalDistanceId = $this->autoMatchedDistanceId;
                    $measurement = DistanceMeasurement::find($finalDistanceId);
                    
                    if ($measurement) {
                        $dmOldLog = trim($measurement->keterangan ?? '');
                        $newLog = "[$timestamp] Dipilih otomatis dari Pindah Jalur (Siswa: {$student->nama_lengkap}) oleh $userName\n\n";
                        
                        $measurement->update([
                            'is_used' => true,
                            'keterangan' => $newLog . $dmOldLog
                        ]);
                        
                        // Sync distance to student table and periodic data
                        $student->jarak_sekolah_meter = $measurement->jarak_meter;
                        if ($student->periodic) {
                            $student->periodic->update(['jarak_sekolah_meter' => $measurement->jarak_meter]);
                        }
                    }
                } elseif ($this->inputDistanceMode === 'manual') {
                    do {
                        $code = strtoupper(\Illuminate\Support\Str::random(6));
                    } while (DistanceMeasurement::where('registration_code', $code)->exists());

                    $newLog = "[$timestamp] Dibuat dari Pindah Jalur Manual (Siswa: {$student->nama_lengkap}) oleh $userName\n\n";

                    $newMeasurement = DistanceMeasurement::create([
                        'registration_code' => $code,
                        'nama_lengkap' => $student->nama_lengkap,
                        'nik' => $student->nik,
                        'nisn' => $student->nisn,
                        'jarak_meter' => $this->temp_jarak_meter,
                        'school_of_origin_id' => $student->school_of_origin_id,
                        'school_info_id' => $student->school_info_id,
                        'academic_year_id' => $student->academic_year_id,
                        'created_by' => auth()->id(),
                        'source' => 'pindah_jalur', 
                        'is_used' => true,
                        'keterangan' => $newLog
                    ]);

                    if ($this->temp_bukti_jarak) {
                        $subfolder = \Illuminate\Support\Str::slug($student->nama_lengkap . ' ' . $student->nisn);
                        $folder = 'distance-docs/' . $subfolder;
                        $path = $this->storeCompressedFile($this->temp_bukti_jarak, $folder);
                        $newMeasurement->update(['bukti_jarak' => $path]);
                        
                        // Tambahkan juga sebagai dokumen siswa
                        $student->documents()->create([
                            'jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)', 
                            'file_path' => $path, 
                            'status' => 'valid'
                        ]);
                    }
                    
                    $finalDistanceId = $newMeasurement->id;
                    
                    // Update distance in student table and periodic data
                    $student->jarak_sekolah_meter = $this->temp_jarak_meter;
                    if ($student->periodic) {
                        $student->periodic->update(['jarak_sekolah_meter' => $this->temp_jarak_meter]);
                    }
                }
            }

            $prefix = $newPath->prefix_panitia ?? '';
            
            // Logika Dinamis: Cek riwayat nomor pendaftaran terdahulu di jalur target ini
            $restoredNo = null;
            $previousHistory = PathChangeHistory::where('student_id', $student->id)
                ->where('old_path_id', $this->targetPathId)
                ->whereNotNull('old_no_pendaftaran')
                ->latest()
                ->first();

            if ($previousHistory) {
                $oldCandidateNo = $previousHistory->old_no_pendaftaran;
                $isOccupied = Student::where('no_pendaftaran', $oldCandidateNo)
                    ->where('academic_year_id', $student->academic_year_id)
                    ->exists();
                if (!$isOccupied) {
                    $restoredNo = $oldCandidateNo;
                }
            }

            if ($restoredNo) {
                $newNoPendaftaran = $restoredNo;
            } else {
                $lastStudent = Student::where('academic_year_id', $student->academic_year_id)
                    ->where('no_pendaftaran', 'like', $prefix . '%')
                    ->orderBy('no_pendaftaran', 'desc')
                    ->first();

                $nextNumber = 1;
                if ($lastStudent) {
                    $lastNo = str_replace($prefix, '', $lastStudent->no_pendaftaran);
                    preg_match('/\d+/', $lastNo, $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }

                $newNoPendaftaran = $student->no_pendaftaran;
                while (true) {
                    $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                        $newNoPendaftaran = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }
            }

            $oldNoPendaftaran = $student->no_pendaftaran;
            $note = "Pindah jalur dari {$oldPathName} (No. Pendaftaran: {$oldNoPendaftaran}) ke {$newPathName} (No. Pendaftaran Baru: {$newNoPendaftaran}) pada " . now()->format('d/m/Y H:i') . ".\nAlasan: " . $this->reason;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            $logEntry = "[" . now()->format('d/m/Y H:i') . "] " . (auth()->user()->name ?? 'Panitia') . ": Pindah Jalur dari {$oldPathName} ke {$newPathName}. Alasan: " . $this->reason;

            $student->update([
                'no_pendaftaran' => $newNoPendaftaran,
                'admission_path_id' => $this->targetPathId,
                'distance_measurement_id' => $finalDistanceId,
                'jarak_sekolah_meter' => $student->jarak_sekolah_meter,
                'catatan_verifikasi' => $updatedVerificationNote,
                'edit_log' => trim(ltrim(($student->edit_log ?? '') . "\n" . $logEntry)),
            ]);

            $history = PathChangeHistory::create([
                'student_id' => $student->id,
                'old_path_id' => $oldPathId,
                'old_no_pendaftaran' => $oldNoPendaftaran,
                'new_path_id' => $this->targetPathId,
                'new_no_pendaftaran' => $newNoPendaftaran,
                'changed_by_user_id' => auth()->id(),
                'alasan' => $this->reason,
            ]);

            \App\Models\StatusChangeHistory::create([
                'student_id' => $student->id,
                'old_status' => $student->status_seleksi,
                'new_status' => $student->status_seleksi,
                'changed_by_user_id' => auth()->id(),
                'alasan' => "Pindah Jalur dari {$oldPathName} ke {$newPathName}. Alasan: {$this->reason}",
            ]);

            DB::commit();

            $this->savedHistoryId = $history->id;
            $this->showSuccessModal = true;
            $this->closeModal();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', "Gagal memindahkan jalur: " . $e->getMessage());
        }
    }

    public function revertPath($historyId)
    {
        // Permission check: Only Superadmin and Admin Sekolah
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            session()->flash('error', 'Hanya Admin yang dapat membatalkan perpindahan jalur.');
            return;
        }

        $history = PathChangeHistory::find($historyId);
        if (!$history) return;

        $student = Student::find($history->student_id);
        if (!$student) return;

        try {
            DB::beginTransaction();

            $oldPathName = $student->admissionPath?->nama ?? '-';
            $newPath = AdmissionPath::find($history->old_path_id);
            $newPathName = $newPath?->nama ?? '-';

            $prefix = $newPath ? ($newPath->prefix_panitia ?? '') : '';
            
            // Logika Dinamis: Gunakan kembali nomor pendaftaran lama jika masih belum dihuni
            $restoredNo = null;
            if ($history->old_no_pendaftaran) {
                $isOccupied = Student::where('no_pendaftaran', $history->old_no_pendaftaran)
                    ->where('academic_year_id', $student->academic_year_id)
                    ->exists();
                if (!$isOccupied) {
                    $restoredNo = $history->old_no_pendaftaran;
                }
            }

            if ($restoredNo) {
                $revertedNoPendaftaran = $restoredNo;
            } else {
                $lastStudent = Student::where('academic_year_id', $student->academic_year_id)
                    ->where('no_pendaftaran', 'like', $prefix . '%')
                    ->orderBy('no_pendaftaran', 'desc')
                    ->first();

                $nextNumber = 1;
                if ($lastStudent) {
                    $lastNo = str_replace($prefix, '', $lastStudent->no_pendaftaran);
                    preg_match('/\d+/', $lastNo, $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }

                $revertedNoPendaftaran = $student->no_pendaftaran;
                while (true) {
                    $candidateNo = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $student->academic_year_id)->exists()) {
                        $revertedNoPendaftaran = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }
            }

            $currentNoPendaftaran = $student->no_pendaftaran;
            $note = "Pembatalan perpindahan: Kembali ke {$newPathName} (No. Pendaftaran Baru: {$revertedNoPendaftaran}) dari {$oldPathName} (No. Pendaftaran Saat Ini: {$currentNoPendaftaran}) pada " . now()->format('d/m/Y H:i') . " oleh " . auth()->user()->name;
            $updatedVerificationNote = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $note : $note;

            // Jika kembali ke jalur yang bukan berbasis Jarak, kita tidak perlu menghapus ID Jarak, 
            // tapi biasanya ID Jarak dibiarkan saja agar data ukur jarak tidak hilang.
            $student->update([
                'no_pendaftaran' => $revertedNoPendaftaran,
                'admission_path_id' => $history->old_path_id,
                'catatan_verifikasi' => $updatedVerificationNote,
            ]);

            // Hapus riwayat perpindahan ini karena sudah dibatalkan
            $history->delete();

            DB::commit();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Berhasil mengembalikan siswa ke jalur sebelumnya.']);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Gagal mengembalikan jalur: ' . $e->getMessage()]);
        }
    }

    public function resetPindahJalur()
    {
        $this->showSuccessModal = false;
    }

    public function render()
    {
        $user = auth()->user();
        
        $students = Student::query()
            ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
            ->when(!empty($user->school_info_id), fn($q) => $q->where('school_info_id', $user->school_info_id))
            ->when(strlen(trim($this->search)) >= 3, function($q) {
                $q->where(function($sub) {
                    $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                    $sub->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('no_pendaftaran', $likeOperator, '%' . $this->search . '%')
                       ->orWhere('nisn', $likeOperator, '%' . $this->search . '%');
                });
            })
            ->with(['admissionPath', 'schoolOfOrigin'])
            ->orderBy('nama_lengkap')
            ->paginate($this->perPage, ['*'], 'studentPage');

        $histories = PathChangeHistory::query()
            ->whereHas('student', function($q) use ($user) {
                if (!empty($user->school_info_id)) {
                    $q->where('school_info_id', $user->school_info_id);
                }
            })
            ->with(['student', 'oldPath', 'newPath', 'user'])
            ->latest()
            ->paginate(5, ['*'], 'historyPage');

        return view('livewire.panitia.pindah-jalur', [
            'students' => $students,
            'histories' => $histories
        ]);
    }

    private function storeCompressedFile($file, $folder)
    {
        $extension = strtolower($file->extension());
        $baseFileName = 'bukti-jarak-' . time();
        
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $image = \Intervention\Image\ImageManager::gd()->read($file->getRealPath());
                if ($image->width() > 1200) $image->scale(width: 1200);
                
                $path = $folder . '/' . $baseFileName . '.jpg';
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$image->toJpeg(75));
                return $path;
            } catch (\Exception $e) {}
        }
        
        return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public');
    }
}
