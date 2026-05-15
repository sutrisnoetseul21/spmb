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

class FrontendRegistrationFormV3 extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['registrasi'] ?? false)) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses fitur Registrasi Siswa Baru.');
            }
        }

        $this->form->fill([
            'school_info_id' => auth()->user()->school_info_id,
            'school_info_name_display' => auth()->user()?->schoolInfo?->nama_sekolah ?? '-',
            'academic_year_id' => AcademicYear::where('is_aktif', true)->first()?->id,
            'academic_year_name_display' => AcademicYear::where('is_aktif', true)->first()?->nama ?? '-',
            'tanggal_mendaftar' => now()->format('Y-m-d'),
            'status_seleksi' => 'draft',
            'created_by' => auth()->id(),
        ]);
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
                                        ->default(fn () => auth()->user()?->schoolInfo?->nama_sekolah ?? '-')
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
                                            $schoolId = $get('school_info_id') ?? auth()->user()->school_info_id;
                                            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                                            if ($schoolId) $query->where('school_info_id', $schoolId);
                                            if ($activeYear) $query->where('academic_year_id', $activeYear->id);
                                        })
                                        ->preload()
                                        ->searchable()
                                        ->required(),
                                    Forms\Components\Select::make('school_of_origin_id')
                                        ->label('Sekolah Asal (SD/MI)')
                                        ->relationship('schoolOfOrigin', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?? auth()->user()->school_info_id;
                                            if ($schoolId) $query->where('school_info_id', $schoolId);
                                        })
                                        ->searchable()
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
                                    Forms\Components\DatePicker::make('tanggal_mendaftar')
                                        ->label('Tanggal Mendaftar')
                                        ->default(now())
                                        ->required(),
                                ]),
                            Forms\Components\Select::make('status_seleksi')
                                ->label('Status Pendaftaran')
                                ->options(['draft' => 'Draft', 'verified' => 'Verifikasi'])
                                ->default('draft')
                                ->required(),
                            Forms\Components\Hidden::make('school_info_id'),
                            Forms\Components\Hidden::make('academic_year_id'),
                            Forms\Components\Hidden::make('created_by')->default(fn() => auth()->id()),
                            Forms\Components\Hidden::make('student_id'),
                        ]),

                    // STEP 2: IDENTITAS DIRI
                    Forms\Components\Wizard\Step::make('Identitas')
                        ->icon('heroicon-o-user')
                        ->description('Data pribadi')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('nisn')
                                        ->label('NISN')
                                        ->maxLength(10)
                                        ->unique('students', 'nisn', ignoreRecord: true, modifyRuleUsing: fn ($rule, $get) => $rule->ignore($get('student_id') ?: 'NULL')),
                                    Forms\Components\TextInput::make('nik')
                                        ->label('NIK')
                                        ->maxLength(16)
                                        ->required()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, $state) {
                                            if (strlen($state) === 16) {
                                                $student = \App\Models\Student::where('nik', $state)->first();
                                                if ($student) {
                                                    $set('student_id', $student->id);
                                                    $set('nama_lengkap', $student->nama_lengkap);
                                                    $set('nisn', $student->nisn);
                                                    $set('school_of_origin_id', $student->school_of_origin_id);
                                                    $set('jarak_sekolah_meter', $student->jarak_sekolah_meter);
                                                } else {
                                                    $set('student_id', null);
                                                }
                                            }
                                        }),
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
                                    Forms\Components\TextInput::make('no_hp')->label('No. HP / WhatsApp Siswa')->tel(),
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
                                            Forms\Components\TextInput::make('tahun_lahir_ayah')->label('Thn Lahir')->numeric()->maxLength(4),
                                            Forms\Components\Select::make('pendidikan_ayah')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ayah')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Petani' => 'Petani', 'Buruh' => 'Buruh', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ayah')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Fieldset::make('Ibu Kandung')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_ibu')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_ibu')->label('NIK')->maxLength(16),
                                            Forms\Components\TextInput::make('tahun_lahir_ibu')->label('Thn Lahir')->numeric()->maxLength(4),
                                            Forms\Components\Select::make('pendidikan_ibu')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ibu')->options(['Ibu Rumah Tangga' => 'Ibu Rumah Tangga', 'PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ibu')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Fieldset::make('Wali (Opsional)')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_wali')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_wali')->label('NIK'),
                                            Forms\Components\TextInput::make('tahun_lahir_wali')->label('Thn Lahir'),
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
                                            $mtk = (float)($get('nilai_tka_mtk') ?? 0);
                                            $bindo = (float)($get('nilai_tka_bindo') ?? 0);
                                            $set('nilai_tka', round(($mtk + $bindo) / 2, 2));
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)(($mtk + $bindo) / 2) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', round($total, 2));
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka_mtk')
                                        ->label('Nilai TKA MTK')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $mtk = (float)($get('nilai_tka_mtk') ?? 0);
                                            $bindo = (float)($get('nilai_tka_bindo') ?? 0);
                                            $set('nilai_tka', round(($mtk + $bindo) / 2, 2));
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)(($mtk + $bindo) / 2) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', round($total, 2));
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka_bindo')
                                        ->label('Nilai TKA B.Indo')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $mtk = (float)($get('nilai_tka_mtk') ?? 0);
                                            $bindo = (float)($get('nilai_tka_bindo') ?? 0);
                                            $set('nilai_tka', round(($mtk + $bindo) / 2, 2));
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)(($mtk + $bindo) / 2) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', round($total, 2));
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka')
                                        ->label('Total TKA (Rata-rata)')
                                        ->numeric()
                                        ->readOnly()
                                        ->extraAttributes(['class' => 'bg-gray-100']),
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
                                            Forms\Components\TextInput::make('tahun')->numeric()->label('Tahun'),
                                            Forms\Components\Select::make('peringkat')->options(['Juara 1' => 'Juara 1', 'Juara 2' => 'Juara 2', 'Juara 3' => 'Juara 3', 'Harapan' => 'Harapan']),
                                            Forms\Components\TextInput::make('skor')->label('Skor')->numeric()->default(0)->live(onBlur: true),
                                        ])
                                        ->columns(3)
                                        ->defaultItems(0)
                                        ->live()
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $achievements = $get('achievements_data') ?? [];
                                            $skorPrestasi = array_reduce($achievements, fn ($carry, $item) => $carry + (float)($item['skor'] ?? 0), 0);
                                            $set('grade_data.skor_prestasi', $skorPrestasi);
                                            $rapor = (float)($get('grade_data.rata_rata_rapor') ?? 0);
                                            $mtk = (float)($get('grade_data.nilai_tka_mtk') ?? 0);
                                            $bindo = (float)($get('grade_data.nilai_tka_bindo') ?? 0);
                                            $tka = ($mtk + $bindo) / 2;
                                            $set('grade_data.nilai_tka', round($tka, 2));
                                            $set('grade_data.skor_akhir', round($rapor + $tka + $skorPrestasi, 2));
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
                ->submitAction(view('livewire.partials.wizard-submit-button')),
            ])
            ->columns(1)
            ->statePath('data')
            ->model(Student::class);
    }

    public function create()
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data) {
            $studentData = \Illuminate\Support\Arr::except($data, ['parent_data', 'grade_data', 'achievements_data', 'documents_data', 'welfares_data', 'student_id']);
            
            $student = Student::updateOrCreate(
                ['nik' => $data['nik']],
                $studentData
            );

            if (!empty($data['parent_data'])) {
                $student->parent()->updateOrCreate(['student_id' => $student->id], $data['parent_data']);
            }
            if (!empty($data['grade_data'])) {
                $student->grade()->updateOrCreate(['student_id' => $student->id], $data['grade_data']);
            }
            if (!empty($data['achievements_data'])) {
                // For achievements, it's safer to sync or clear and recreate since it's a repeater
                $student->achievements()->delete();
                foreach ($data['achievements_data'] as $ach) {
                    $student->achievements()->create($ach);
                }
            }
            if (!empty($data['documents_data'])) {
                // For documents, we only add new ones or update by type if possible. 
                // But repeater doesn't easily track which one is which. 
                // We'll just add them for now, or you might want to handle it differently.
                foreach ($data['documents_data'] as $doc) {
                    $student->documents()->create($doc);
                }
            }
            if (!empty($data['welfares_data'])) {
                $student->welfares()->delete();
                foreach ($data['welfares_data'] as $wel) {
                    $student->welfares()->create($wel);
                }
            }
        });

        session()->flash('success', 'Data pendaftar berhasil disimpan!');
        
        // Reset form
        $this->form->fill([
            'school_info_id' => auth()->user()->school_info_id,
            'school_info_name_display' => auth()->user()?->schoolInfo?->nama_sekolah ?? '-',
            'academic_year_id' => AcademicYear::where('is_aktif', true)->first()?->id,
            'academic_year_name_display' => AcademicYear::where('is_aktif', true)->first()?->nama ?? '-',
            'tanggal_mendaftar' => now()->format('Y-m-d'),
            'status_seleksi' => 'draft',
            'created_by' => auth()->id(),
        ]);
        
        return redirect(public_url('/pendaftaranv3'));
    }

    public function render()
    {
        return view('livewire.frontend-registration-form-v3');
    }
}
