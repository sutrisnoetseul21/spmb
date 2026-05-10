<?php

namespace App\Livewire\Panitia;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\SchoolOfOrigin;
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
    public $showSuccessModal = false;
    public $savedStudentId;

    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;

    public $student_id;
    public $school_of_origin_id;
    public $searchOriginSchool = '';

    public $existing_bukti_url;
    public $existing_bukti_ext;

    public function mount()
    {
        $id = request()->query('id');
        if ($id) {
            $student = Student::with('documents')->find($id);
            if ($student) {
                $this->student_id = $student->id;
                $this->nama_siswa = $student->nama_lengkap;
                $this->nisn = $student->nisn;
                $this->nik = $student->nik;
                $this->jarak_meter = $student->jarak_sekolah_meter;
                $this->school_of_origin_id = $student->school_of_origin_id;
                $this->searchOriginSchool = $student->schoolOfOrigin?->nama ?? '';
                
                $doc = $student->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                if ($doc) {
                    $this->existing_bukti_url = \Illuminate\Support\Facades\Storage::url($doc->file_path);
                    $this->existing_bukti_ext = pathinfo($doc->file_path, PATHINFO_EXTENSION);
                }
            }
        }
    }

    public function rules()
    {
        return [
            'nama_siswa' => 'required|string|max:255',
            'nisn' => [
                'nullable', 
                'numeric', 
                'digits:10', 
                \Illuminate\Validation\Rule::unique('students', 'nisn')->ignore($this->student_id)
            ],
            'nik' => [
                'required', 
                'numeric', 
                'digits:16', 
                \Illuminate\Validation\Rule::unique('students', 'nik')->ignore($this->student_id)
            ],
            'jarak_meter' => 'required|numeric|min:0',
            'school_of_origin_id' => 'required',
            'bukti_jarak' => ($this->student_id ? 'nullable|' : 'required|') . 'file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    protected $messages = [
        'nama_siswa.required' => 'Nama lengkap wajib diisi.',
        'nisn.digits' => 'NISN harus 10 digit angka.',
        'nisn.unique' => 'NISN ini sudah terdaftar di sistem.',
        'nik.required' => 'NIK wajib diisi.',
        'nik.unique' => 'NIK ini sudah terdaftar di sistem.',
        'school_of_origin_id.required' => 'Sekolah Asal wajib diisi.',
        'nik.digits' => 'NIK harus 16 digit angka.',
        'jarak_meter.required' => 'Jarak ke sekolah wajib diisi.',
        'jarak_meter.numeric' => 'Jarak harus berupa angka.',
        'bukti_jarak.required' => 'Bukti ukur jarak (Surat Domisili/KK/Peta) wajib diunggah.',
        'bukti_jarak.mimes' => 'Format file harus JPG, PNG, atau PDF.',
        'bukti_jarak.max' => 'Ukuran file maksimal 2MB.',
    ];

    public function save()
    {
        if (!get_setting('enable_ukur_jarak', true)) {
            session()->flash('error', 'Mohon maaf, fitur ukur jarak saat ini sedang dinonaktifkan oleh Admin.');
            return;
        }

        $this->validate();

        DB::beginTransaction();
        try {
            // Find or create student based on NIK or NISN
            if ($this->student_id) {
                $student = Student::find($this->student_id);
            } else {
                $query = Student::where('nik', $this->nik);
                if (!empty($this->nisn)) {
                    $query->orWhere('nisn', $this->nisn);
                }
                $student = $query->first();
            }

            if ($student) {
                // Update existing
                $student->update([
                    'nama_lengkap' => $this->nama_siswa,
                    'jarak_sekolah_meter' => $this->jarak_meter,
                    // If NISN/NIK differs but matches one of them, we update to ensure consistency
                    'nik' => $this->nik,
                    'nisn' => $this->nisn,
                    'school_of_origin_id' => $this->school_of_origin_id,
                ]);
            } else {
                $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                $schoolId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;

                // Create new
                $student = Student::create([
                    'nama_lengkap' => $this->nama_siswa,
                    'nisn' => $this->nisn,
                    'nik' => $this->nik,
                    'jarak_sekolah_meter' => $this->jarak_meter,
                    'school_of_origin_id' => $this->school_of_origin_id,
                    'created_by' => Auth::id(),
                    // Assign active academic year and school info
                    'academic_year_id' => $activeYear?->id,
                    'school_info_id' => $schoolId,
                    // Since it's a manual entry of distance, we set status to draft
                    'status_seleksi' => 'draft',
                    'is_ukur_jarak' => true,
                ]);
            }

            // Handle file upload
            if ($this->bukti_jarak) {
                // Compression logic
                $extension = strtolower($this->bukti_jarak->extension());
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                    try {
                        $manager = \Intervention\Image\ImageManager::gd();
                        $image = $manager->read($this->bukti_jarak->getRealPath());
                        
                        // Resize if too large (max width 1200px)
                        if ($image->width() > 1200) {
                            $image->scale(width: 1200);
                        }
                        
                        $fileName = 'compressed_' . time() . '_' . $this->bukti_jarak->hashName();
                        $path = 'dokumen_siswa/' . $fileName;
                        
                        // Use public disk
                        $encoded = $image->toJpeg(75); // 75% quality
                        \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$encoded);
                    } catch (\Exception $e) {
                        // Fallback if compression fails
                        $path = $this->bukti_jarak->store('dokumen_siswa', 'public');
                    }
                } else {
                    $path = $this->bukti_jarak->store('dokumen_siswa', 'public');
                }
                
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

            $this->savedStudentId = $student->id;
            $this->showSuccessModal = true;
            
            session()->flash('success', 'Data ukuran jarak atas nama ' . $this->nama_siswa . ' berhasil disimpan!');
            // We don't reset everything yet so the modal can show context if needed, 
            // or we reset and just keep the student ID for the print link.
            // $this->reset(['nama_siswa', 'nisn', 'nik', 'jarak_meter', 'bukti_jarak', 'school_of_origin_id', 'searchOriginSchool']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function selectSchool($id, $nama)
    {
        $this->school_of_origin_id = $id;
        $this->searchOriginSchool = $nama;
    }

    public function clearSchool()
    {
        $this->school_of_origin_id = null;
        $this->searchOriginSchool = '';
    }

    public function resetForm()
    {
        $this->reset(['nama_siswa', 'nisn', 'nik', 'jarak_meter', 'bukti_jarak', 'school_of_origin_id', 'searchOriginSchool', 'student_id', 'showSuccessModal', 'savedStudentId', 'existing_bukti_url', 'existing_bukti_ext', 'showQuickSchoolModal', 'new_school_nama', 'new_school_npsn']);
    }

    public function saveQuickSchool()
    {
        $this->validate([
            'new_school_nama' => 'required|min:3',
            'new_school_npsn' => 'nullable|numeric|digits:8',
        ]);

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;

        $school = SchoolOfOrigin::create([
            'nama' => $this->new_school_nama,
            'npsn' => $this->new_school_npsn,
            'school_info_id' => $schoolId,
            'academic_year_id' => $activeYear?->id,
        ]);

        $this->school_of_origin_id = $school->id;
        $this->searchOriginSchool = $school->nama;
        $this->showQuickSchoolModal = false;
        $this->reset(['new_school_nama', 'new_school_npsn']);
        
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Sekolah baru berhasil ditambahkan!']);
    }

    public function render()
    {
        $schoolsOfOrigin = SchoolOfOrigin::where('nama', 'like', '%' . $this->searchOriginSchool . '%')
                                ->orWhere('npsn', 'like', '%' . $this->searchOriginSchool . '%')
                                ->orderBy('nama')
                                ->take(100)
                                ->get();
                                
        return view('livewire.panitia.ukur-jarak', [
            'schoolsOfOrigin' => $schoolsOfOrigin,
            'isBlocked' => !get_setting('enable_ukur_jarak', true)
        ]);
    }
}
