<?php

namespace App\Livewire\Panitia;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UkurJarak extends Component
{
    use WithFileUploads;

    public $nama_siswa;
    public $nisn;
    public $nik;
    public $jarak_meter;
    public $bukti_jarak; // File upload

    protected $rules = [
        'nama_siswa' => 'required|string|max:255',
        'nisn' => 'required|numeric|digits:10',
        'nik' => 'required|numeric|digits:16',
        'jarak_meter' => 'required|numeric|min:0',
        'bukti_jarak' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Max 2MB
    ];

    protected $messages = [
        'nama_siswa.required' => 'Nama lengkap wajib diisi.',
        'nisn.required' => 'NISN wajib diisi.',
        'nisn.digits' => 'NISN harus 10 digit angka.',
        'nik.required' => 'NIK wajib diisi.',
        'nik.digits' => 'NIK harus 16 digit angka.',
        'jarak_meter.required' => 'Jarak ke sekolah wajib diisi.',
        'jarak_meter.numeric' => 'Jarak harus berupa angka.',
        'bukti_jarak.required' => 'Bukti ukur jarak (Surat Domisili/KK/Peta) wajib diunggah.',
        'bukti_jarak.mimes' => 'Format file harus JPG, PNG, atau PDF.',
        'bukti_jarak.max' => 'Ukuran file maksimal 2MB.',
    ];

    public function save()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            // Find or create student based on NIK or NISN
            $student = Student::where('nik', $this->nik)->orWhere('nisn', $this->nisn)->first();

            if ($student) {
                // Update existing
                $student->update([
                    'nama_lengkap' => $this->nama_siswa,
                    'jarak_sekolah_meter' => $this->jarak_meter,
                    // If NISN/NIK differs but matches one of them, we update to ensure consistency
                    'nik' => $this->nik,
                    'nisn' => $this->nisn,
                ]);
            } else {
                // Create new
                $student = Student::create([
                    'nama_lengkap' => $this->nama_siswa,
                    'nisn' => $this->nisn,
                    'nik' => $this->nik,
                    'jarak_sekolah_meter' => $this->jarak_meter,
                    'created_by' => Auth::id(),
                    // Since it's a manual entry of distance, we set status to draft
                    'status_seleksi' => 'draft',
                ]);
            }

            // Handle file upload
            if ($this->bukti_jarak) {
                $path = $this->bukti_jarak->store('dokumen_siswa', 'public');
                
                // Save or update document
                StudentDocument::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'jenis_dokumen' => 'bukti_jarak',
                    ],
                    [
                        'file_path' => $path,
                        'status' => 'valid', // Set valid by default since panitia uploaded it
                    ]
                );
            }

            DB::commit();

            session()->flash('success', 'Data ukuran jarak atas nama ' . $this->nama_siswa . ' berhasil disimpan!');
            $this->reset(['nama_siswa', 'nisn', 'nik', 'jarak_meter', 'bukti_jarak']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.panitia.ukur-jarak');
    }
}
