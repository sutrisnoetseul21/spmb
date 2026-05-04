<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class FrontendRegistrationFormV2 extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public ?Student $student = null;
    public bool $readonly = false;

    public function mount(?Student $student = null, bool $readonly = false): void
    {
        $this->readonly = $readonly;
        if ($student && $student->exists) {
            $this->student = $student;
            
            $formData = $student->toArray();
            
            // Format dates for Filament form
            if ($student->tanggal_mendaftar) {
                $formData['tanggal_mendaftar'] = $student->tanggal_mendaftar->format('Y-m-d');
            }
            
            // Fill relationships
            $formData['parent_data'] = $student->parent?->toArray() ?? [];
            $formData['grade_data'] = $student->grade?->toArray() ?? [];
            $formData['achievements_data'] = $student->achievements->toArray() ?? [];
            $formData['documents_data'] = $student->documents->toArray() ?? [];
            $formData['welfares_data'] = $student->welfares->toArray() ?? [];
            
            // Display names
            $formData['school_info_name_display'] = $student->schoolInfo?->nama_sekolah ?? '-';
            $formData['academic_year_name_display'] = $student->academicYear?->nama ?? '-';
            
            $this->form->fill($formData);
        } else {
            $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
            $schoolName = \App\Models\SchoolInfo::find($schoolId)?->nama_sekolah ?? '-';

            $this->form->fill([
                'school_info_id' => $schoolId,
                'school_info_name_display' => $schoolName,
                'academic_year_id' => AcademicYear::where('is_aktif', true)->first()?->id,
                'academic_year_name_display' => AcademicYear::where('is_aktif', true)->first()?->nama ?? '-',
                'tanggal_mendaftar' => now()->format('Y-m-d'),
                'status_seleksi' => 'draft',
                'created_by' => auth()->id(),
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([

                    // STEP 1: INFORMASI PENDAFTARAN
                    Forms\Components\Wizard\Step::make('Pendaftaran')
                        ->icon('heroicon-o-document-text')
                        ->description('Info pendaftaran')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('school_info_name_display')
                                        ->label('Sekolah Tujuan')
                                        ->default(fn () => app()->bound('currentSchool') ? app('currentSchool')->nama_sekolah : (auth()->user()?->schoolInfo?->nama_sekolah ?? '-'))
                                        ->disabled()
                                        ->dehydrated(false),
                                    Forms\Components\TextInput::make('academic_year_name_display')
                                        ->label('Tahun Pelajaran')
                                        ->default(fn () => \App\Models\AcademicYear::where('is_aktif', true)->first()?->nama ?? '-')
                                        ->disabled()
                                        ->dehydrated(false),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Select::make('admission_path_id')
                                        ->label('Jalur Pendaftaran')
                                        ->relationship('admissionPath', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?: (auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id);
                                            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                                            if ($schoolId) $query->where('school_info_id', $schoolId);
                                            if ($activeYear) $query->where('academic_year_id', $activeYear->id);
                                        })
                                        ->preload()
                                        ->required(),
                                    Forms\Components\Select::make('school_of_origin_id')
                                        ->label('Sekolah Asal (SD/MI)')
                                        ->relationship('schoolOfOrigin', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?: (auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id);
                                            if ($schoolId) $query->where('school_info_id', $schoolId);
                                        })
                                        ->preload()
                                        ->required(),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('no_pendaftaran')
                                        ->label('No Pendaftaran')
                                        ->helperText('Diisi manual oleh Panitia Seleksi/Verifikator.')
                                        ->maxLength(20)
                                        ->unique('students', 'no_pendaftaran', ignoreRecord: true, modifyRuleUsing: fn ($rule, $get) => $rule->where('school_info_id', $get('school_info_id'))),
                                    Forms\Components\Select::make('tanggal_mendaftar')
                                        ->label('Tanggal Mendaftar')
                                        ->options(function () {
                                            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                                            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
                                                ->first();
                                                
                                            $dates = [];
                                            if ($schedule) {
                                                if ($schedule->tgl_pendaftaran_1) $dates[$schedule->tgl_pendaftaran_1->format('Y-m-d')] = $schedule->tgl_pendaftaran_1->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                                if ($schedule->tgl_pendaftaran_2) $dates[$schedule->tgl_pendaftaran_2->format('Y-m-d')] = $schedule->tgl_pendaftaran_2->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                                if ($schedule->tgl_pendaftaran_3) $dates[$schedule->tgl_pendaftaran_3->format('Y-m-d')] = $schedule->tgl_pendaftaran_3->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                            }
                                            
                                            // Ensure current value is in options if editing
                                            if ($this->student && $this->student->tanggal_mendaftar) {
                                                $currentDate = $this->student->tanggal_mendaftar->format('Y-m-d');
                                                if (!isset($dates[$currentDate])) {
                                                    $dates[$currentDate] = $this->student->tanggal_mendaftar->locale('id')->isoFormat('dddd, D MMMM YYYY') . ' (Database)';
                                                }
                                            }

                                            return $dates;
                                        })
                                        ->default(now()->format('Y-m-d'))
                                        ->required(),
                                ]),
                            Forms\Components\Select::make('status_seleksi')
                                ->label('Status Pendaftaran')
                                ->options([
                                    'draft' => 'Draft', 
                                    'verified' => 'Verifikasi',
                                    'accepted' => 'Diterima',
                                    'rejected' => 'Ditolak',
                                    'withdrawn' => 'Mengundurkan Diri',
                                ])
                                ->default('draft')
                                ->required(),
                            Forms\Components\Hidden::make('school_info_id'),
                            Forms\Components\Hidden::make('academic_year_id'),
                            Forms\Components\Hidden::make('created_by')->default(fn() => auth()->id()),
                        ]),

                    // STEP 2: IDENTITAS DIRI
                    Forms\Components\Wizard\Step::make('Identitas')
                        ->icon('heroicon-o-user')
                        ->description('Data pribadi')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('nisn')->label('NISN')->maxLength(10)->unique('students', 'nisn'),
                                    Forms\Components\TextInput::make('nik')->label('NIK')->maxLength(16)->required(),
                                    Forms\Components\TextInput::make('no_kk')->label('Nomor KK')->maxLength(16),
                                    Forms\Components\TextInput::make('no_reg_akta')->label('No Registrasi Akta Lahir'),
                                ]),
                            Forms\Components\TextInput::make('nama_lengkap')->required(),
                            Forms\Components\Grid::make(3)
                                ->schema([
                                    Forms\Components\Select::make('jenis_kelamin')->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])->required(),
                                    Forms\Components\TextInput::make('tempat_lahir')->required(),
                                    Forms\Components\DatePicker::make('tanggal_lahir')->required(),
                                    Forms\Components\TextInput::make('jumlah_saudara_kandung')->numeric()->label('Jml Saudara Kandung'),
                                    Forms\Components\TextInput::make('anak_ke')->numeric()->label('Anak Ke-'),
                                ]),
                        ]),

                    // STEP 3: ALAMAT, KONTAK & ORANG TUA
                    Forms\Components\Wizard\Step::make('Alamat & Keluarga')
                        ->icon('heroicon-o-map-pin')
                        ->description('Alamat & orang tua')
                        ->schema([
                            Forms\Components\TextInput::make('alamat_jalan')->label('Alamat Rumah / Jalan')->required()->columnSpanFull(),
                            Forms\Components\Grid::make(3)
                                ->schema([
                                    Forms\Components\TextInput::make('dusun')->label('Nama Dusun'),
                                    Forms\Components\TextInput::make('rt')->label('RT')->numeric(),
                                    Forms\Components\TextInput::make('rw')->label('RW')->numeric(),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('desa_kelurahan')->label('Desa/Kelurahan'),
                                    Forms\Components\TextInput::make('kecamatan')->label('Kecamatan'),
                                    Forms\Components\TextInput::make('kabupaten_kota')->label('Kabupaten/Kota'),
                                    Forms\Components\TextInput::make('provinsi')->label('Provinsi'),
                                    Forms\Components\TextInput::make('kodepos')->label('Kode Pos'),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Select::make('tempat_tinggal')
                                        ->label('Tempat Tinggal')
                                        ->options([
                                            '01) Bersama orang tua' => '01) Bersama orang tua',
                                            '02) Wali' => '02) Wali',
                                            '03) Kos' => '03) Kos',
                                            '04) Asrama' => '04) Asrama',
                                            '05) Panti Asuhan' => '05) Panti Asuhan',
                                        ]),
                                    Forms\Components\Select::make('mode_transportasi')
                                        ->label('Mode Transportasi')
                                        ->options([
                                            'Bersepeda' => 'Bersepeda',
                                            'Kendaraan Bermotor' => 'Kendaraan Bermotor',
                                            'Mobil' => 'Mobil',
                                            'Transportasi Umum' => 'Transportasi Umum',
                                            'Lainnya' => 'Lainnya',
                                        ]),
                                ]),
                            Forms\Components\Fieldset::make('Kontak')
                                ->schema([
                                    Forms\Components\TextInput::make('no_hp_ortu')->label('No HP (WhatsApp)')->tel(),
                                    Forms\Components\TextInput::make('no_telp_rumah')->label('Telp Rumah')->tel(),
                                    Forms\Components\TextInput::make('email')->label('Email')->email(),
                                ])->columns(3),

                            // Data Orang Tua embedded
                            Forms\Components\Group::make()
                                ->statePath('parent_data')
                                ->schema([
                                    Forms\Components\Fieldset::make('Ayah Kandung')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_ayah')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_ayah')->label('NIK')->maxLength(16),
                                            Forms\Components\TextInput::make('tahun_lahir_ayah')->label('Thn Lahir')->numeric()->maxLength(4)->minValue(1940)->maxValue(now()->year - 20)->nullable()->validationMessages(['min' => 'Tahun lahir minimal 1940', 'max' => 'Tahun lahir maksimal ' . (now()->year - 20)]),
                                            Forms\Components\Select::make('pendidikan_ayah')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ayah')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Petani' => 'Petani', 'Buruh' => 'Buruh', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ayah')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Fieldset::make('Ibu Kandung')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_ibu')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_ibu')->label('NIK')->maxLength(16),
                                            Forms\Components\TextInput::make('tahun_lahir_ibu')->label('Thn Lahir')->numeric()->maxLength(4)->minValue(1940)->maxValue(now()->year - 20)->nullable()->validationMessages(['min' => 'Tahun lahir minimal 1940', 'max' => 'Tahun lahir maksimal ' . (now()->year - 20)]),
                                            Forms\Components\Select::make('pendidikan_ibu')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ibu')->options(['Ibu Rumah Tangga' => 'Ibu Rumah Tangga', 'PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ibu')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Fieldset::make('Wali (Opsional)')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_wali')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_wali')->label('NIK'),
                                            Forms\Components\TextInput::make('tahun_lahir_wali')->label('Thn Lahir')->numeric()->maxValue(now()->year - 20)->minValue(1940)->nullable()->validationMessages(['min' => 'Tahun lahir minimal 1940', 'max' => 'Tahun lahir maksimal ' . (now()->year - 20)]),
                                            Forms\Components\Select::make('pendidikan_wali')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_wali')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_wali')->options(['<500k' => '< 500rb', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                ]),
                        ]),

                    // STEP 4: DATA PERIODIK & NILAI
                    Forms\Components\Wizard\Step::make('Akademik')
                        ->icon('heroicon-o-academic-cap')
                        ->description('Nilai & periodik')
                        ->schema([
                            Forms\Components\Grid::make(3)
                                ->schema([
                                    Forms\Components\TextInput::make('tinggi_badan')->label('Tinggi (cm)')->numeric()->suffix('cm'),
                                    Forms\Components\TextInput::make('berat_badan')->label('Berat (kg)')->numeric()->suffix('kg'),
                                    Forms\Components\TextInput::make('lingkar_kepala')->label('Lingkar Kepala (cm)')->numeric()->suffix('cm'),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('jarak_sekolah_meter')->label('Jarak ke Sekolah (m)')->numeric()->suffix('m'),
                                    Forms\Components\TextInput::make('waktu_tempuh_menit')->label('Waktu Tempuh (menit)')->numeric()->suffix('menit'),
                                ]),
                            Forms\Components\Fieldset::make('Nilai Rapor & TKA')
                                ->statePath('grade_data')
                                ->schema([
                                    Forms\Components\TextInput::make('rata_rata_rapor')
                                        ->label('Rata-rata Rapor')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
                                            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

                                            $rapor = (float)($get('rata_rata_rapor') ?? 0) * ($bobotRapot / 100);
                                            $tka = (float)($get('nilai_tka') ?? 0) * ($bobotTka / 100);
                                            $prestasi = (float)($get('skor_prestasi') ?? 0);

                                            $set('skor_akhir', $rapor + $tka + $prestasi);
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka')
                                        ->label('Nilai TKA')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
                                            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

                                            $rapor = (float)($get('rata_rata_rapor') ?? 0) * ($bobotRapot / 100);
                                            $tka = (float)($get('nilai_tka') ?? 0) * ($bobotTka / 100);
                                            $prestasi = (float)($get('skor_prestasi') ?? 0);

                                            $set('skor_akhir', $rapor + $tka + $prestasi);
                                        }),
                                    Forms\Components\TextInput::make('skor_prestasi')
                                        ->label('Rekap Skor Prestasi')
                                        ->numeric()
                                        ->readOnly(),
                                    Forms\Components\TextInput::make('skor_akhir')
                                        ->label('Total Nilai')
                                        ->numeric()
                                        ->columnSpanFull()
                                        ->readOnly()
                                        ->extraAttributes(['class' => 'bg-gray-100 font-bold']),
                                ])->columns(2),

                            Forms\Components\Fieldset::make('Data Prestasi')
                                ->schema([
                                    Forms\Components\Repeater::make('achievements_data')
                                        ->label('Daftar Prestasi')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_lomba')->label('Nama Lomba')->required(),
                                            Forms\Components\Select::make('tingkat')->options([
                                                'Sekolah' => 'Sekolah', 'Kecamatan' => 'Kecamatan', 'Kabupaten' => 'Kabupaten', 'Provinsi' => 'Provinsi', 'Nasional' => 'Nasional', 'Internasional' => 'Internasional'
                                            ])->required(),
                                            Forms\Components\TextInput::make('tahun')->numeric()->label('Tahun')->minValue(1940)->maxValue(now()->year)->validationMessages(['min' => 'Tahun minimal 1940', 'max' => 'Tahun tidak boleh melebihi tahun sekarang']),
                                            Forms\Components\Select::make('peringkat')->options(['Juara 1' => 'Juara 1', 'Juara 2' => 'Juara 2', 'Juara 3' => 'Juara 3', 'Harapan' => 'Harapan']),
                                            Forms\Components\TextInput::make('skor')->label('Skor')->numeric()->default(0)->live(onBlur: true),
                                            Forms\Components\FileUpload::make('file_piagam')
                                                ->label('Upload Piagam/Sertifikat')
                                                ->disk('public')
                                                ->directory('student-achievements')
                                                ->visibility('public')
                                                ->required(fn ($get) => (float)($get('skor') ?? 0) > 0)
                                                ->helperText('Wajib diupload jika ada skor prestasi.'),
                                        ])
                                        ->columns(2)
                                        ->defaultItems(0)
                                        ->live()
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $achievements = $get('achievements_data') ?? [];
                                            $skorPrestasi = array_reduce($achievements, fn ($carry, $item) => $carry + (float)($item['skor'] ?? 0), 0);
                                            
                                            $set('grade_data.skor_prestasi', $skorPrestasi);
                                            
                                            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
                                            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

                                            $rapor = (float)($get('grade_data.rata_rata_rapor') ?? 0) * ($bobotRapot / 100);
                                            $tka = (float)($get('grade_data.nilai_tka') ?? 0) * ($bobotTka / 100);

                                            $set('grade_data.skor_akhir', $rapor + $tka + $skorPrestasi);
                                        }),
                                ]),
                        ]),

                    // STEP 5: DOKUMEN & BANTUAN
                    Forms\Components\Wizard\Step::make('Dokumen')
                        ->icon('heroicon-o-folder')
                        ->description('Berkas & bantuan')
                        ->schema([
                            Forms\Components\Fieldset::make('Upload Dokumen')
                                ->schema([
                                    Forms\Components\Repeater::make('documents_data')
                                        ->label('Berkas Dokumen')
                                        ->schema([
                                            Forms\Components\Select::make('jenis_dokumen')
                                                ->options([
                                                    'KK' => 'Kartu Keluarga', 'Akta' => 'Akta Kelahiran', 'Ijazah' => 'Ijazah/SKL', 'Rapor' => 'Rapor', 'Foto' => 'Pas Foto', 'KIP' => 'Kartu PIP/KIP', 'Lainnya' => 'Lainnya'
                                                ])->required(),
                                            Forms\Components\FileUpload::make('file_path')
                                                ->label('File')
                                                ->disk('public')
                                                ->directory('student-docs')
                                                ->visibility('public')
                                                ->required(),
                                        ])->columns(2)->defaultItems(0),
                                ]),

                            Forms\Components\Fieldset::make('Keanggotaan PIP/KIP')
                                ->schema([
                                    Forms\Components\Grid::make(3)
                                        ->schema([
                                            Forms\Components\Toggle::make('punya_kip')->label('Punya KIP?')->reactive(),
                                            Forms\Components\TextInput::make('nomor_kip')->label('Nomor KIP')->visible(fn(callable $get) => $get('punya_kip')),
                                            Forms\Components\Toggle::make('penerima_kip')->label('Tetap menerima PIP/KIP?')->visible(fn(callable $get) => $get('punya_kip'))->reactive(),
                                            Forms\Components\Select::make('alasan_menolak_pip')
                                                ->label('Alasan Menolak PIP')
                                                ->options([
                                                    '01) Dilarang pemda karena menerima bantuan serupa' => '01) Dilarang pemda karena menerima bantuan serupa',
                                                    '02) Menolak' => '02) Menolak',
                                                    '03) Sudah mampu' => '03) Sudah mampu',
                                                ])
                                                ->visible(fn(callable $get) => $get('punya_kip') && !$get('penerima_kip'))
                                                ->columnSpan(2),
                                        ]),
                                ]),

                            Forms\Components\Fieldset::make('Kesejahteraan Peserta Didik')
                                ->schema([
                                    Forms\Components\Repeater::make('welfares_data')
                                        ->label('Kartu Bantuan')
                                        ->schema([
                                            Forms\Components\Select::make('jenis')
                                                ->label('Jenis Kesejahteraan')
                                                ->options([
                                                    '01) PKH' => '01) PKH', '02) PIP' => '02) PIP', '03) Kartu Perlindungan Sosial' => '03) Kartu Perlindungan Sosial', '04) Kartu Keluarga Sejahtera' => '04) Kartu Keluarga Sejahtera', '05) Kartu Kesehatan' => '05) Kartu Kesehatan',
                                                ])
                                                ->required(),
                                            Forms\Components\TextInput::make('nomor_kartu')->label('Nomor Kartu')->required(),
                                            Forms\Components\TextInput::make('nama_di_kartu')->label('Nama di Kartu'),
                                        ])->columns(3)->defaultItems(0),
                                ]),
                        ]),

                ])
                ->skippable()
                ->contained(false)
                ->disabled($this->readonly)
                ->submitAction(!$this->readonly ? view('livewire.partials.wizard-submit-button') : null),
            ])
            ->columns(1)
            ->statePath('data')
            ->model(Student::class);
    }

    public function create()
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data) {
            $studentData = \Illuminate\Support\Arr::except($data, ['parent_data', 'grade_data', 'achievements_data', 'documents_data', 'welfares_data']);
            
            if ($this->student) {
                $this->student->update($studentData);
                $student = $this->student;
                
                // Clear existing relationships for complex types (optional but safer for simple logic)
                $student->achievements()->delete();
                $student->documents()->delete();
                $student->welfares()->delete();
            } else {
                $student = Student::create($studentData);
            }

            if (!empty($data['parent_data'])) {
                $student->parent()->updateOrCreate(['student_id' => $student->id], $data['parent_data']);
            }
            if (!empty($data['grade_data'])) {
                $student->grade()->updateOrCreate(['student_id' => $student->id], $data['grade_data']);
            }
            if (!empty($data['achievements_data'])) {
                foreach ($data['achievements_data'] as $ach) {
                    $student->achievements()->create($ach);
                }
            }
            if (!empty($data['documents_data'])) {
                foreach ($data['documents_data'] as $doc) {
                    $student->documents()->create($doc);
                }
            }
            if (!empty($data['welfares_data'])) {
                foreach ($data['welfares_data'] as $wel) {
                    $student->welfares()->create($wel);
                }
            }
        });

        session()->flash('success', $this->student ? 'Data pendaftar berhasil diperbarui!' : 'Data pendaftar berhasil disimpan!');
        
        if ($this->student) {
            return redirect(public_url('/daftar-peserta'));
        }

        // Reset form for new registrations
        $schoolId = auth()->user()->school_info_id ?: \App\Models\SchoolInfo::first()?->id;
        $schoolName = \App\Models\SchoolInfo::find($schoolId)?->nama_sekolah ?? '-';

        $this->form->fill([
            'school_info_id' => $schoolId,
            'school_info_name_display' => $schoolName,
            'academic_year_id' => AcademicYear::where('is_aktif', true)->first()?->id,
            'academic_year_name_display' => AcademicYear::where('is_aktif', true)->first()?->nama ?? '-',
            'tanggal_mendaftar' => now()->format('Y-m-d'),
            'status_seleksi' => 'draft',
            'created_by' => auth()->id(),
        ]);
        
        return redirect(public_url('/pendaftaran'));
    }

    public function render()
    {
        return view('livewire.frontend-registration-form-v2');
    }
}
