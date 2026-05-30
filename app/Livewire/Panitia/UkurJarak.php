<?php
 
 namespace App\Livewire\Panitia;
 
 use Livewire\Component;
 use Livewire\WithFileUploads;
 use Livewire\WithPagination;
 use App\Models\DistanceMeasurement;
 use App\Models\SchoolOfOrigin;
 use App\Models\Student;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Facades\Auth;
 use Illuminate\Support\Facades\Storage;
 use Illuminate\Support\Str;
 
 class UkurJarak extends Component
 {
    use WithFileUploads, WithPagination;
 
    // View state
    public string $viewMode = 'list'; // list or form
    public string $search = '';
    public int $perPage = 10;
    public int $perPageTrash = 5;
    public bool $hasPermission = true;
 
    // Form state
    public $nama_siswa;
    public $nisn;
    public $nik;
    public $jarak_meter;
    public $bukti_jarak; // File upload
    public $showConfirmModal = false;
    public $showSuccessModal = false;
    public $savedMeasurementId;
    public $registration_code;
 
    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;
 
    public $measurement_id;
    public $school_of_origin_id;
    public $searchOriginSchool = '';
 
    public $existing_bukti_url;
    public $existing_bukti_ext;

    // Log catatan perubahan (opsional, diisi panitia)
    public $catatan_edit = '';
 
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
            $measurement = DistanceMeasurement::find($id);
            if ($measurement) {
                $this->loadMeasurement($measurement);
                $this->viewMode = 'form';
            }
        }
    }
 
    public function setMode($mode, $id = null)
    {
        $this->viewMode = $mode;
        if ($mode === 'form') {
            if ($id) {
                $measurement = DistanceMeasurement::find($id);
                if ($measurement) $this->loadMeasurement($measurement);
            } else {
                $this->resetForm();
            }
        } else {
            $this->resetPage();
        }
    }
 
    private function loadMeasurement(DistanceMeasurement $measurement)
    {
        $this->measurement_id = $measurement->id;
        $this->registration_code = $measurement->registration_code;
        $this->nama_siswa = $measurement->nama_lengkap;
        $this->nisn = $measurement->nisn;
        $this->nik = $measurement->nik;
        $this->jarak_meter = $measurement->jarak_meter;
        $this->school_of_origin_id = $measurement->school_of_origin_id;
        $this->searchOriginSchool = $measurement->schoolOfOrigin?->nama ?? '';
        
        if ($measurement->bukti_jarak) {
            $this->existing_bukti_url = Storage::url($measurement->bukti_jarak);
            $this->existing_bukti_ext = pathinfo($measurement->bukti_jarak, PATHINFO_EXTENSION);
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
            'measurement_id', 'registration_code', 'nama_siswa', 'nisn', 'nik', 'jarak_meter', 
            'bukti_jarak', 'school_of_origin_id', 'searchOriginSchool',
            'existing_bukti_url', 'existing_bukti_ext', 'catatan_edit'
        ]);
    }

    /**
     * Buat entri log perubahan untuk distance_measurements.keterangan
     * Dipanggil saat setiap edit di /ukur-jarak (is_used true maupun false)
     */
    private function buildLogEntry(DistanceMeasurement $dm, array $changes): string
    {
        $statusNote = $dm->is_used ? '' : ' [Data belum terpakai]';
        $changesText = implode('; ', $changes);
        $catatan = $this->catatan_edit ? '. Catatan: ' . $this->catatan_edit : '';
        return '[' . now()->format('d/m/Y H:i') . '] '
            . Auth::user()->name
            . ' (ukur-jarak): '
            . $changesText
            . $catatan
            . $statusNote;
    }
 
    public function rules()
    {
        return [
            'nama_siswa' => 'required|string|max:255',
            'nisn' => [
                'nullable', 
                $this->nisn ? 'numeric' : '', 
                $this->nisn ? 'digits:10' : '', 
            ],
            'nik' => [
                'nullable', 
                $this->nik ? 'numeric' : '', 
                $this->nik ? 'digits:16' : '', 
            ],
            'jarak_meter' => 'required|numeric|min:0',
            'school_of_origin_id' => 'required',
            'bukti_jarak' => ($this->measurement_id ? 'nullable|' : 'required|') . 'file|mimes:jpg,jpeg,png,pdf|max:20480',
        ];
    }

    protected $messages = [
        'nama_siswa.required' => 'Nama lengkap wajib diisi.',
        'nisn.digits' => 'NISN harus 10 digit angka.',
        'nisn.unique' => 'NISN ini sudah ada di data ukur jarak.',
        'nik.required' => 'NIK wajib diisi.',
        'nik.unique' => 'NIK ini sudah ada di data ukur jarak.',
        'school_of_origin_id.required' => 'Sekolah Asal wajib diisi.',
        'nik.digits' => 'NIK harus 16 digit angka.',
        'jarak_meter.required' => 'Jarak ke sekolah wajib diisi.',
        'jarak_meter.numeric' => 'Jarak harus berupa angka.',
        'bukti_jarak.required' => 'Bukti ukur jarak wajib diunggah.',
        'bukti_jarak.mimes' => 'Format file harus JPG, PNG, atau PDF.',
        'bukti_jarak.max' => 'Ukuran file maksimal 20MB.',
    ];
 
    public function canEdit(DistanceMeasurement $measurement): bool
    {
        $user = auth()->user();
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) return true;
        
        // Pembuat data bisa mengedit jika belum digunakan
        if ($measurement->created_by === $user->id && !$measurement->is_used) return true;
        
        return false;
    }
 
    public function canDelete(DistanceMeasurement $measurement): bool
    {
        $user = auth()->user();
        
        // Superadmin & Admin Sekolah selalu bisa menghapus (selama tidak digunakan)
        if ($user->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            return !$measurement->is_used;
        }

        // Pembuat data bisa menghapus jika belum digunakan
        if ($measurement->created_by === $user->id) {
            return !$measurement->is_used;
        }

        return false;
    }
 
    public function confirmSave()
    {
        // Deteksi apakah ini mode edit terbatas (data sudah dipakai)
        $isEditTerbatas = false;
        if ($this->measurement_id) {
            $existing = DistanceMeasurement::find($this->measurement_id);
            $isEditTerbatas = $existing?->is_used ?? false;
        }

        if ($isEditTerbatas) {
            // Mode edit terbatas: hanya validasi jarak dan bukti
            // SKIP CEK duplikat NIK/NISN karena data memang sudah ada di students
            $this->validate([
                'jarak_meter' => 'required|numeric|min:0',
                'bukti_jarak' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ], [
                'jarak_meter.required' => 'Jarak ke sekolah wajib diisi.',
                'jarak_meter.numeric'  => 'Jarak harus berupa angka.',
            ]);
            $this->showConfirmModal = true;
            return;
        }

        // Mode normal (is_used = false): validasi penuh seperti biasa
        $this->validate();

        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $academic_year_id = $activeYear?->id;
        $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;

        // === CEK 1: Duplikat NIK/NISN di tabel students ===
        $dupErrors = [];
        $nikStudent  = \App\Models\Student::where('academic_year_id', $academic_year_id)->where('nik', $this->nik)->first();
        $nisnStudent = \App\Models\Student::where('academic_year_id', $academic_year_id)->where('nisn', $this->nisn)->first();

        foreach ([['field' => 'nik', 'conflict' => $nikStudent], ['field' => 'nisn', 'conflict' => $nisnStudent]] as $check) {
            $conflict = $check['conflict'];
            $field    = $check['field'];
            $label    = strtoupper($field);
            if (!$conflict) continue;

            $msg = match($conflict->status_seleksi) {
                'withdrawn' => "$label ini sebelumnya mencabut berkas pendaftaran (No: {$conflict->no_pendaftaran}).",
                'rejected'  => "$label ini sudah dinyatakan Tidak Diterima pada pendaftaran (No: {$conflict->no_pendaftaran}).",
                default     => (function() use ($conflict, $label) {
                    $statusLabel = match($conflict->status_seleksi) {
                        'draft'    => 'Menunggu Verifikasi',
                        'verified' => 'Terverifikasi',
                        'accepted' => 'Diterima',
                        'reserve'  => 'Cadangan',
                        default    => ucfirst($conflict->status_seleksi),
                    };
                    return "$label ini sudah terdaftar sebagai Peserta atas nama: {$conflict->nama_lengkap} (No: {$conflict->no_pendaftaran}, Status: $statusLabel).";
                })(),
            };
            $this->addError($field, $msg);
            $dupErrors[$field] = $msg;
        }

        if (!empty($dupErrors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($dupErrors);
        }

        // === CEK 2: Duplikat NIK/NISN di tabel distance_measurements ===
        $dmErrors = [];
        
        $nikDmQuery  = \App\Models\DistanceMeasurement::where('school_info_id', $schoolInfoId)
            ->where('academic_year_id', $academic_year_id)->where('nik', $this->nik);
        $nisnDmQuery = \App\Models\DistanceMeasurement::where('school_info_id', $schoolInfoId)
            ->where('academic_year_id', $academic_year_id)->where('nisn', $this->nisn);
            
        if ($this->measurement_id) {
            $nikDmQuery->where('id', '!=', $this->measurement_id);
            $nisnDmQuery->where('id', '!=', $this->measurement_id);
        }
        
        $nikDm  = $nikDmQuery->first();
        $nisnDm = $nisnDmQuery->first();

        foreach ([['field' => 'nik', 'dm' => $nikDm], ['field' => 'nisn', 'dm' => $nisnDm]] as $check) {
            $dm    = $check['dm'];
            $field = $check['field'];
            $label = strtoupper($field);
            if (!$dm) continue;

            $jarak = number_format($dm->jarak_meter ?? 0, 0, ',', '.');
            $msg = !$dm->is_used
                ? "$label ini sudah ada di data Ukur Jarak (Kode: {$dm->registration_code}, Nama: {$dm->nama_lengkap}, Jarak: {$jarak} m)."
                : "$label ini sudah ada di data Ukur Jarak dan sudah digunakan pada Pendaftaran (Kode: {$dm->registration_code}).";
            $this->addError($field, $msg);
            $dmErrors[$field] = $msg;
        }

        if (!empty($dmErrors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($dmErrors);
        }

        $this->showConfirmModal = true;
    }
 
    private function generateCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (DistanceMeasurement::where('registration_code', $code)->exists());
        
        return $code;
    }

    public function save()
    {
        $this->showConfirmModal = false;

        $existing = $this->measurement_id ? DistanceMeasurement::find($this->measurement_id) : null;

        // Guard: cek izin edit
        if ($existing && !$this->canEdit($existing)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk mengedit data ini.']);
            return;
        }

        if (!get_setting('enable_ukur_jarak', true)) {
            session()->flash('error', 'Mohon maaf, fitur ukur jarak saat ini sedang dinonaktifkan oleh Admin.');
            return;
        }

        $isEditTerbatas = $existing?->is_used ?? false;

        // Guard: edit data is_used=true hanya untuk admin/superadmin
        if ($isEditTerbatas && !Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Admin Sekolah/Superadmin yang dapat mengedit data yang sudah digunakan dalam pendaftaran.']);
            return;
        }

        try {
            DB::beginTransaction();

            // =====================================================
            // MODE EDIT TERBATAS: data is_used = true
            // Hanya update jarak + bukti + log keterangan
            // Sync otomatis ke students.jarak_sekolah_meter
            // =====================================================
            if ($isEditTerbatas) {
                $changes = [];
                if ((float)$existing->jarak_meter !== (float)$this->jarak_meter) {
                    $changes[] = 'Jarak: ' . number_format($existing->jarak_meter, 0, ',', '.') . 'm → ' . number_format($this->jarak_meter, 0, ',', '.') . 'm';
                }

                $updateData = ['jarak_meter' => $this->jarak_meter];

                if ($this->bukti_jarak) {
                    $subfolder = Str::slug($existing->nama_lengkap . ' ' . ($existing->nisn ?? $existing->registration_code));
                    $folder    = 'distance-docs/' . $subfolder;
                    $path      = $this->storeCompressedFile($this->bukti_jarak, $folder, $existing);
                    $updateData['bukti_jarak'] = $path;
                    $changes[] = 'Bukti jarak diperbarui';
                }

                // Buat log entry
                $logEntry = $this->buildLogEntry($existing, $changes ?: ['Disimpan ulang tanpa perubahan jarak']);
                $updateData['keterangan'] = trim(ltrim(($existing->keterangan ?? '') . "\n" . $logEntry));

                $existing->update($updateData);

                // Sync ke students: update jarak_sekolah_meter
                Student::where('distance_measurement_id', $existing->id)
                    ->update(['jarak_sekolah_meter' => $this->jarak_meter]);

                DB::commit();
                $this->catatan_edit = '';
                $this->savedMeasurementId = $existing->id;
                $this->showSuccessModal = true;
                return;
            }

            // =====================================================
            // MODE NORMAL: data is_used = false (create atau edit bebas)
            // =====================================================
            $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
            $activeYear   = \App\Models\AcademicYear::where('is_aktif', true)->first();

            $data = [
                'nama_lengkap'       => $this->nama_siswa,
                'nisn'               => $this->nisn,
                'nik'                => $this->nik,
                'jarak_meter'        => $this->jarak_meter,
                'school_of_origin_id'=> $this->school_of_origin_id,
                'school_info_id'     => $schoolInfoId,
                'academic_year_id'   => $activeYear?->id,
                'created_by'         => Auth::id(),
                'source'             => 'ukur_jarak',
            ];

            if (!$this->measurement_id) {
                $data['registration_code'] = $this->generateCode();
            }

            $measurement = DistanceMeasurement::updateOrCreate(['id' => $this->measurement_id], $data);

            if ($this->bukti_jarak) {
                $subfolder = Str::slug($measurement->nama_lengkap . ' ' . ($measurement->nisn ?? $measurement->registration_code));
                $folder    = 'distance-docs/' . $subfolder;
                $path      = $this->storeCompressedFile($this->bukti_jarak, $folder, $measurement);
                $measurement->update(['bukti_jarak' => $path]);
            }

            // Log untuk edit (bukan create baru)
            if ($this->measurement_id && $existing) {
                $changes = [];
                if ($existing->nama_lengkap !== $this->nama_siswa)
                    $changes[] = 'Nama: ' . $existing->nama_lengkap . ' → ' . $this->nama_siswa;
                if ((float)$existing->jarak_meter !== (float)$this->jarak_meter)
                    $changes[] = 'Jarak: ' . number_format($existing->jarak_meter, 0, ',', '.') . 'm → ' . number_format($this->jarak_meter, 0, ',', '.') . 'm';
                if ($existing->nik !== $this->nik)
                    $changes[] = 'NIK: ' . ($existing->nik ?: '-') . ' → ' . ($this->nik ?: '-');
                if ($existing->nisn !== $this->nisn)
                    $changes[] = 'NISN: ' . ($existing->nisn ?: '-') . ' → ' . ($this->nisn ?: '-');
                if ($existing->school_of_origin_id !== (int)$this->school_of_origin_id) {
                    $oldSchool = \App\Models\SchoolOfOrigin::find($existing->school_of_origin_id)?->nama ?? '-';
                    $newSchool = \App\Models\SchoolOfOrigin::find($this->school_of_origin_id)?->nama ?? '-';
                    $changes[] = 'Sekolah Asal: ' . $oldSchool . ' → ' . $newSchool;
                }
                if ($this->bukti_jarak)
                    $changes[] = 'Bukti jarak diperbarui';

                if (!empty($changes) || $this->catatan_edit) {
                    $logEntry = $this->buildLogEntry($measurement, $changes ?: ['Update data']);
                    $measurement->update(['keterangan' => trim(ltrim(($measurement->keterangan ?? '') . "\n" . $logEntry))]);
                }
            }

            DB::commit();
            $this->catatan_edit = '';
            $this->savedMeasurementId = $measurement->id;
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
 
    public function deleteMeasurement($id)
    {
        $measurement = DistanceMeasurement::find($id);
        if ($measurement) {
            if ($measurement->is_used) {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Data tidak bisa dihapus karena sudah digunakan dalam pendaftaran.']);
                return;
            }
            if ($this->canDelete($measurement)) {
                $measurement->delete();
                $this->dispatch('notify', ['type' => 'success', 'message' => 'Data ukur jarak berhasil dipindahkan ke Sampah.']);
            } else {
                $this->dispatch('notify', ['type' => 'error', 'message' => 'Anda tidak memiliki izin untuk menghapus data ini.']);
            }
        }
    }

    public function restoreMeasurement($id)
    {
        $measurement = DistanceMeasurement::onlyTrashed()->find($id);
        if ($measurement) {
            $measurement->restore();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data ukur jarak berhasil dipulihkan.']);
        }
    }

    public function forceDeleteMeasurement($id)
    {
        if (!auth()->user()->hasRole('superadmin')) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Hanya Superadmin yang dapat menghapus permanen.']);
            return;
        }

        $measurement = DistanceMeasurement::onlyTrashed()->find($id);
        if ($measurement) {
            // Hapus file bukti jarak jika ada
            if ($measurement->bukti_jarak) {
                Storage::disk('public')->delete($measurement->bukti_jarak);
            }
            $measurement->forceDelete();
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Data ukur jarak berhasil dihapus permanen.']);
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
 
    public function exportExcel()
    {
        $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $query = DistanceMeasurement::query()
            ->where('school_info_id', $schoolInfoId)
            ->where(function($q) use ($likeOperator) {
                $q->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                  ->orWhere('nik', $likeOperator, '%' . $this->search . '%')
                  ->orWhere('nisn', $likeOperator, '%' . $this->search . '%')
                  ->orWhere('registration_code', $likeOperator, '%' . $this->search . '%');
            });
            
        $ids = $query->pluck('id')->toArray();
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DistanceMeasurementExport($ids),
            'DATA_UKUR_JARAK_' . date('Ymd_His') . '.xlsx'
        );
    }
 
    public function render()
    {
        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        if ($this->viewMode === 'list') {
            $schoolInfoId = Auth::user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
            $measurements = DistanceMeasurement::query()
                ->where('school_info_id', $schoolInfoId)
                ->where(function($q) use ($likeOperator) {
                    $q->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('nik', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('nisn', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('registration_code', $likeOperator, '%' . $this->search . '%');
                })
                ->with(['schoolOfOrigin', 'creator'])
                ->latest()
                ->paginate($this->perPage);
 
            $deletedMeasurements = DistanceMeasurement::onlyTrashed()
                ->where('school_info_id', $schoolInfoId)
                ->where(function($q) use ($likeOperator) {
                    $q->where('nama_lengkap', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('nik', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('nisn', $likeOperator, '%' . $this->search . '%')
                      ->orWhere('registration_code', $likeOperator, '%' . $this->search . '%');
                })
                ->with(['schoolOfOrigin', 'creator'])
                ->latest()
                ->paginate($this->perPageTrash, ['*'], 'trashPage');

            return view('livewire.panitia.ukur-jarak', [
                'measurements'        => $measurements,
                'deletedMeasurements' => $deletedMeasurements,
                'isBlocked'           => !get_setting('enable_ukur_jarak', true),
                'isEditTerbatas'      => false,
            ]);
        }

        $schoolsOfOrigin = SchoolOfOrigin::where('nama', $likeOperator, '%' . $this->searchOriginSchool . '%')
                                ->orWhere('npsn', $likeOperator, '%' . $this->searchOriginSchool . '%')
                                ->orderBy('nama')
                                ->take(100)
                                ->get();

        // Cek apakah data yang sedang diedit sudah is_used
        $currentMeasurement = $this->measurement_id ? DistanceMeasurement::find($this->measurement_id) : null;

        return view('livewire.panitia.ukur-jarak', [
            'schoolsOfOrigin' => $schoolsOfOrigin,
            'isBlocked'       => !get_setting('enable_ukur_jarak', true),
            'isEditTerbatas'  => $currentMeasurement?->is_used ?? false,
        ]);
    }

    private function storeCompressedFile($file, $folder, $measurement)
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
