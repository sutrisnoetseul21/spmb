<?php
 
 namespace App\Livewire\Panitia;
 
 use Livewire\Component;
 use Livewire\WithFileUploads;
 use Livewire\WithPagination;
 use App\Models\Student;
 use App\Models\StudentDocument;
 use App\Models\SchoolOfOrigin;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Facades\Auth;
 
 class UkurJarak extends Component
 {
    use WithFileUploads, WithPagination;
 
    // View state
    public string $viewMode = 'list'; // list or form
    public string $search = '';
    public int $perPage = 10;
    public bool $hasPermission = true;
 
    // Form state
    public $nama_siswa;
    public $nisn;
    public $nik;
    public $jarak_meter;
    public $bukti_jarak; // File upload
    public $showConfirmModal = false;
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
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['ukur_jarak'] ?? false)) {
                $this->hasPermission = false;
                return;
            }
        }

        $id = request()->query('id');
        if ($id) {
            $student = Student::with('documents')->find($id);
            if ($student) {
                $this->loadStudent($student);
                $this->viewMode = 'form';
            }
        }
    }
 
    public function setMode($mode, $id = null)
    {
        $this->viewMode = $mode;
        if ($mode === 'form') {
            if ($id) {
                $student = Student::with('documents')->find($id);
                if ($student) $this->loadStudent($student);
            } else {
                $this->resetForm();
            }
        } else {
            $this->resetPage();
        }
    }
 
    private function loadStudent(Student $student)
    {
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
 
    public function selectSchool($id)
    {
        $school = SchoolOfOrigin::find($id);
        if ($school) {
            $this->school_of_origin_id = $school->id;
            $this->searchOriginSchool = $school->nama;
        }
    }

    public function clearSchool()
    {
        $this->school_of_origin_id = null;
        $this->searchOriginSchool = '';
    }

    private function resetForm()
    {
        $this->reset([
            'student_id', 'nama_siswa', 'nisn', 'nik', 'jarak_meter', 
            'bukti_jarak', 'school_of_origin_id', 'searchOriginSchool',
            'existing_bukti_url', 'existing_bukti_ext'
        ]);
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
 
    public function canEdit(Student $student): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) return true;
        if ($user->hasAnyRole(['panitia', 'input_peserta']) && $student->created_by === $user->id) return true;
        return false;
    }

    public function canDelete(Student $student): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) return true;
        if ($user->hasAnyRole(['panitia', 'input_peserta']) && $student->created_by === $user->id) return true;
        return false;
    }

    public function confirmSave()
    {
        $this->validate();
        $this->showConfirmModal = true;
    }

    public function save()
    {
        $this->showConfirmModal = false;
        
        if ($this->student_id) {
            $existingStudent = Student::find($this->student_id);
            if ($existingStudent && !$this->canEdit($existingStudent)) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengedit data ini.']);
                return;
            }
        }
        if (!get_setting('enable_ukur_jarak', true)) {
            session()->flash('error', 'Mohon maaf, fitur ukur jarak saat ini sedang dinonaktifkan oleh Admin.');
            return;
        }
 
        try {
            DB::beginTransaction();
 
            $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
 
            $student = Student::updateOrCreate(['id' => $this->student_id], [
                'nama_lengkap' => $this->nama_siswa,
                'nisn' => $this->nisn,
                'nik' => $this->nik,
                'jarak_sekolah_meter' => $this->jarak_meter,
                'school_of_origin_id' => $this->school_of_origin_id,
                'is_ukur_jarak' => true,
                'status_seleksi' => 'draft',
                'school_info_id' => $schoolInfoId,
                'academic_year_id' => $activeYear?->id,
                'created_by' => Auth::id()
            ]);
 
            if ($this->bukti_jarak) {
                // Delete old document if exists
                StudentDocument::where('student_id', $student->id)->where('jenis_dokumen', 'bukti_jarak')->delete();

                // Define student subfolder: [nama_lengkap]_[nisn]
                $subfolder = \Illuminate\Support\Str::slug($student->nama_lengkap . ' ' . $student->nisn);
                $folder = 'student-docs/' . $subfolder;

                $cleanJenis = 'bukti-jarak';
                $firstName = \Illuminate\Support\Str::slug(explode(' ', $student->nama_lengkap)[0]);
                $fileName = $cleanJenis . '-' . $firstName . '-' . $student->nisn . '-' . time() . '.' . $this->bukti_jarak->getClientOriginalExtension();

                $path = $this->bukti_jarak->storeAs($folder, $fileName, 'public');
                StudentDocument::create([
                    'student_id' => $student->id,
                    'jenis_dokumen' => 'bukti_jarak',
                    'file_path' => $path
                ]);
            }
 
            DB::commit();
            
            $this->savedStudentId = $student->id;
            $this->showSuccessModal = true;
 
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function resetUkurJarak()
    {
        $this->showSuccessModal = false;
        $this->setMode('list');
    }
 
    public function deleteParticipant($id)
    {
        $student = Student::find($id);
        if ($student && $this->canDelete($student)) {
            $student->delete();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data ukur jarak berhasil dihapus.']);
        } else {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk menghapus data ini.']);
        }
    }
 
    public function addQuickSchool()
    {
        $this->validate([
            'new_school_nama' => 'required|string|max:255',
            'new_school_npsn' => 'nullable|numeric|digits:8'
        ]);
 
        $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
 
        $school = SchoolOfOrigin::create([
            'nama' => $this->new_school_nama,
            'npsn' => $this->new_school_npsn,
            'school_info_id' => $schoolInfoId
        ]);
 
        $this->school_of_origin_id = $school->id;
        $this->searchOriginSchool = $school->nama;
        $this->showQuickSchoolModal = false;
        $this->reset(['new_school_nama', 'new_school_npsn']);
        
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Sekolah baru berhasil ditambahkan!']);
    }
 
    public function render()
    {
        if ($this->viewMode === 'list') {
            $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
            $participants = Student::query()
                ->where('school_info_id', $schoolInfoId)
                ->where('is_ukur_jarak', true)
                ->where(function($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                      ->orWhere('nik', 'like', '%' . $this->search . '%')
                      ->orWhere('nisn', 'like', '%' . $this->search . '%');
                })
                ->with(['schoolOfOrigin', 'documents', 'createdBy'])
                ->latest()
                ->paginate($this->perPage);
 
            return view('livewire.panitia.ukur-jarak', [
                'participants' => $participants,
                'isBlocked' => !get_setting('enable_ukur_jarak', true)
            ]);
        }
 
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
