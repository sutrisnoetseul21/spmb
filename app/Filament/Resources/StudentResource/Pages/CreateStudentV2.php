<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms\Form;
use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;

class CreateStudentV2 extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    protected static ?string $title = 'Tambah Pendaftar (Versi Wizard)';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    // STEP 1: INFORMASI PENDAFTARAN
                    Forms\Components\Wizard\Step::make('Informasi Pendaftaran')
                        ->icon('heroicon-m-document-text')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Hidden::make('school_info_id')
                                        ->default(fn () => \App\Models\SchoolInfo::first()?->id)
                                        ->required()
                                        ->dehydrated(),
                                    Forms\Components\Select::make('academic_year_id')
                                        ->label('Tahun Pelajaran')
                                        ->relationship('academicYear', 'nama')
                                        ->default(fn () => \App\Models\AcademicYear::where('is_aktif', true)->first()?->id)
                                        ->required()
                                        ->disabled()
                                        ->dehydrated(),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Select::make('admission_path_id')
                                        ->label('Jalur Pendaftaran')
                                        ->relationship('admissionPath', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?? auth()->user()->school_info_id;
                                            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                                            
                                            if ($schoolId) {
                                                $query->where('school_info_id', $schoolId);
                                            }
                                            
                                            if ($activeYear) {
                                                $query->where('academic_year_id', $activeYear->id);
                                            }
                                        })
                                        ->preload()
                                        ->searchable()
                                        ->required(),
                                    Forms\Components\Select::make('school_of_origin_id')
                                        ->label('Sekolah Asal (SD/MI)')
                                        ->relationship('schoolOfOrigin', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?? auth()->user()->school_info_id;
                                            if ($schoolId) {
                                                $query->where('school_info_id', $schoolId);
                                            }
                                        })
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->createOptionForm([
                                            Forms\Components\Hidden::make('school_info_id')
                                                ->default(fn () => \App\Models\SchoolInfo::first()?->id),
                                            Forms\Components\TextInput::make('nama')
                                                ->label('Nama Sekolah Asal')
                                                ->placeholder('Contoh: SD Negeri 1 Jakarta')
                                                ->required()
                                                ->maxLength(255),
                                            Forms\Components\TextInput::make('npsn')
                                                ->label('NPSN (Jika ada)')
                                                ->maxLength(255),
                                            Forms\Components\Textarea::make('alamat')
                                                ->label('Alamat Sekolah')
                                                ->rows(2),
                                        ]),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('no_pendaftaran')
                                        ->label('No Pendaftaran')
                                        ->helperText('Diisi manual oleh Panitia Seleksi/Verifikator.')
                                        ->maxLength(20)
                                        ->unique(ignoreRecord: true, modifyRuleUsing: fn (\Illuminate\Validation\Rules\Unique $rule, Forms\Get $get) => $rule->where('school_info_id', $get('school_info_id'))),
                                    Forms\Components\Select::make('tanggal_mendaftar')
                                        ->label('Tanggal Mendaftar')
                                        ->options(function () {
                                            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                                            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
                                                ->first();
                                                
                                            if (!$schedule) return [];
                                            
                                            $dates = [];
                                            if ($schedule->tgl_pendaftaran_1) $dates[$schedule->tgl_pendaftaran_1->format('Y-m-d')] = $schedule->tgl_pendaftaran_1->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                            if ($schedule->tgl_pendaftaran_2) $dates[$schedule->tgl_pendaftaran_2->format('Y-m-d')] = $schedule->tgl_pendaftaran_2->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                            if ($schedule->tgl_pendaftaran_3) $dates[$schedule->tgl_pendaftaran_3->format('Y-m-d')] = $schedule->tgl_pendaftaran_3->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                            
                                            if (empty($dates) && $schedule->tgl_pendaftaran_mulai && $schedule->tgl_pendaftaran_selesai) {
                                                $start = $schedule->tgl_pendaftaran_mulai;
                                                $end = $schedule->tgl_pendaftaran_selesai;
                                                while ($start <= $end) {
                                                    $dates[$start->format('Y-m-d')] = $start->locale('id')->isoFormat('dddd, D MMMM YYYY');
                                                    $start = $start->copy()->addDay();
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
                                ])
                                ->default('draft')
                                ->required(),
                            Forms\Components\Hidden::make('created_by')
                                ->default(fn() => auth()->id()),
                        ]),

                    // STEP 2: IDENTITAS DIRI
                    Forms\Components\Wizard\Step::make('Identitas Diri')
                        ->icon('heroicon-m-user')
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('nisn')->label('NISN')->maxLength(10)->unique(ignoreRecord: true),
                                    Forms\Components\TextInput::make('nik')->label('NIK')->maxLength(16)->required(),
                                    Forms\Components\TextInput::make('no_kk')->label('Nomor KK')->maxLength(16),
                                    Forms\Components\TextInput::make('no_reg_akta')->label('No Registrasi Akta Lahir'),
                                ]),
                            Forms\Components\TextInput::make('nama_lengkap')->required(),
                            Forms\Components\Grid::make(3)
                                ->schema([
                                    Forms\Components\Select::make('jenis_kelamin')
                                        ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                                        ->required(),
                                    Forms\Components\TextInput::make('tempat_lahir')->required(),
                                    Forms\Components\DatePicker::make('tanggal_lahir')->required(),
                                    Forms\Components\TextInput::make('jumlah_saudara_kandung')->numeric()->label('Jml Saudara Kandung'),
                                    Forms\Components\TextInput::make('anak_ke')->numeric()->label('Anak Ke-'),
                                ]),
                        ]),

                    // STEP 3: ALAMAT & KONTAK
                    Forms\Components\Wizard\Step::make('Alamat & Kontak')
                        ->icon('heroicon-m-map-pin')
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
                            Forms\Components\Section::make('Kontak')
                                ->schema([
                                    Forms\Components\TextInput::make('no_hp_ortu')->label('No HP (WhatsApp)')->tel(),
                                    Forms\Components\TextInput::make('no_telp_rumah')->label('Telp Rumah')->tel(),
                                    Forms\Components\TextInput::make('email')->label('Email')->email(),
                                ])->columns(3),
                        ]),

                    // STEP 4: DATA ORANG TUA
                    Forms\Components\Wizard\Step::make('Data Orang Tua')
                        ->icon('heroicon-m-users')
                        ->schema([
                            Forms\Components\Group::make()
                                ->relationship('parent')
                                ->schema([
                                    Forms\Components\Section::make('Ayah Kandung')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_ayah')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_ayah')->label('NIK')->maxLength(16),
                                            Forms\Components\TextInput::make('tahun_lahir_ayah')->label('Thn Lahir')->numeric()->maxLength(4),
                                            Forms\Components\Select::make('pendidikan_ayah')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ayah')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Petani' => 'Petani', 'Buruh' => 'Buruh', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ayah')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Section::make('Ibu Kandung')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_ibu')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_ibu')->label('NIK')->maxLength(16),
                                            Forms\Components\TextInput::make('tahun_lahir_ibu')->label('Thn Lahir')->numeric()->maxLength(4),
                                            Forms\Components\Select::make('pendidikan_ibu')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1', 'S2' => 'S2'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_ibu')->options(['Ibu Rumah Tangga' => 'Ibu Rumah Tangga', 'PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_ibu')->options(['<500k' => '< 500rb', '500k-1m' => '500rb-1jt', '1m-2m' => '1jt-2jt', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                    Forms\Components\Section::make('Wali (Opsional)')
                                        ->description('Isi jika ada')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_wali')->label('Nama'),
                                            Forms\Components\TextInput::make('nik_wali')->label('NIK'),
                                            Forms\Components\TextInput::make('tahun_lahir_wali')->label('Thn Lahir'),
                                            Forms\Components\Select::make('pendidikan_wali')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_wali')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_wali')->options(['<500k' => '< 500rb', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2)->collapsible()->collapsed(),
                                ]),
                        ]),

                    // STEP 5: DATA PERIODIK
                    Forms\Components\Wizard\Step::make('Data Periodik')
                        ->icon('heroicon-m-clock')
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
                        ]),

                    // STEP 6: NILAI & PRESTASI
                    Forms\Components\Wizard\Step::make('Nilai & Prestasi')
                        ->icon('heroicon-m-academic-cap')
                        ->schema([
                            Forms\Components\Section::make('Nilai Rapor & TKA')
                                ->relationship('grade')
                                ->schema([
                                    Forms\Components\TextInput::make('rata_rata_rapor')
                                        ->label('Rata-rata Rapor')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)($get('nilai_tka_mtk') ?? 0) + (float)($get('nilai_tka_bindo') ?? 0) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', $total);
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka_mtk')
                                        ->label('Nilai TKA MTK')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)($get('nilai_tka_mtk') ?? 0) + (float)($get('nilai_tka_bindo') ?? 0) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', $total);
                                        }),
                                    Forms\Components\TextInput::make('nilai_tka_bindo')
                                        ->label('Nilai TKA B.Indo')
                                        ->numeric()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $total = (float)($get('rata_rata_rapor') ?? 0) + (float)($get('nilai_tka_mtk') ?? 0) + (float)($get('nilai_tka_bindo') ?? 0) + (float)($get('skor_prestasi') ?? 0);
                                            $set('skor_akhir', $total);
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

                            Forms\Components\Section::make('Data Prestasi')
                                ->schema([
                                    Forms\Components\Repeater::make('achievements')
                                        ->relationship('achievements')
                                        ->label('Daftar Prestasi')
                                        ->schema([
                                            Forms\Components\TextInput::make('nama_lomba')->label('Nama Lomba')->required(),
                                            Forms\Components\Select::make('tingkat')->options([
                                                'Sekolah' => 'Sekolah',
                                                'Kecamatan' => 'Kecamatan',
                                                'Kabupaten' => 'Kabupaten',
                                                'Provinsi' => 'Provinsi',
                                                'Nasional' => 'Nasional',
                                                'Internasional' => 'Internasional'
                                            ])->required(),
                                            Forms\Components\TextInput::make('tahun')->numeric()->label('Tahun'),
                                            Forms\Components\Select::make('peringkat')->options(['Juara 1' => 'Juara 1', 'Juara 2' => 'Juara 2', 'Juara 3' => 'Juara 3', 'Harapan' => 'Harapan']),
                                            Forms\Components\TextInput::make('skor')
                                                ->label('Skor')
                                                ->numeric()
                                                ->default(0)
                                                ->live(onBlur: true),
                                            Forms\Components\FileUpload::make('file_piagam')
                                                ->label('Upload Piagam/Sertifikat')
                                                ->disk('public')
                                                ->directory('student-achievements')
                                                ->visibility('public')
                                                ->openable()
                                                ->downloadable()
                                                ->required()
                                                ->helperText('Wajib diupload jika ada skor prestasi.'),
                                        ])
                                        ->columns(2)
                                        ->defaultItems(0)
                                        ->live()
                                        ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get) {
                                            $achievements = $get('achievements') ?? [];
                                            $skorPrestasi = array_reduce($achievements, function ($carry, $item) {
                                                return $carry + (float)($item['skor'] ?? 0);
                                            }, 0);

                                            $set('grade.skor_prestasi', $skorPrestasi);

                                            // Update Total Nilai
                                            $rapor = (float)($get('grade.rata_rata_rapor') ?? 0);
                                            $mtk = (float)($get('grade.nilai_tka_mtk') ?? 0);
                                            $bindo = (float)($get('grade.nilai_tka_bindo') ?? 0);

                                            $set('grade.skor_akhir', $rapor + $mtk + $bindo + $skorPrestasi);
                                        }),
                                ]),
                        ]),

                    // STEP 7: DOKUMEN & BANTUAN
                    Forms\Components\Wizard\Step::make('Dokumen & Bantuan')
                        ->icon('heroicon-m-folder')
                        ->schema([
                            Forms\Components\Section::make('Upload Dokumen')
                                ->schema([
                                    Forms\Components\Repeater::make('documents')
                                        ->relationship('documents')
                                        ->label('Berkas Dokumen')
                                        ->schema([
                                            Forms\Components\Select::make('jenis_dokumen')
                                                ->options([
                                                    'KK' => 'Kartu Keluarga',
                                                    'Akta' => 'Akta Kelahiran',
                                                    'Ijazah' => 'Ijazah/SKL',
                                                    'Rapor' => 'Rapor',
                                                    'Foto' => 'Pas Foto',
                                                    'KIP' => 'Kartu PIP/KIP',
                                                    'Lainnya' => 'Lainnya'
                                                ])->required(),
                                            Forms\Components\FileUpload::make('file_path')
                                                ->label('File')
                                                ->disk('public')
                                                ->directory('student-docs')
                                                ->visibility('public')
                                                ->openable()
                                                ->downloadable(),
                                        ])->columns(2)->defaultItems(0),
                                ]),

                            Forms\Components\Section::make('Keanggotaan PIP/KIP')
                                ->schema([
                                    Forms\Components\Grid::make(3)
                                        ->schema([
                                            Forms\Components\Toggle::make('punya_kip')
                                                ->label('Punya KIP?')
                                                ->reactive(),
                                            Forms\Components\TextInput::make('nomor_kip')
                                                ->label('Nomor KIP')
                                                ->visible(fn(callable $get) => $get('punya_kip')),
                                            Forms\Components\Toggle::make('penerima_kip')
                                                ->label('Tetap menerima PIP/KIP?')
                                                ->visible(fn(callable $get) => $get('punya_kip'))
                                                ->reactive(),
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

                            Forms\Components\Section::make('Kesejahteraan Peserta Didik')
                                ->description('Daftar kartu bantuan (PKH, KKS, dsb)')
                                ->schema([
                                    Forms\Components\Repeater::make('welfares')
                                        ->relationship('welfares')
                                        ->label('Kartu Bantuan')
                                        ->schema([
                                            Forms\Components\Select::make('jenis')
                                                ->label('Jenis Kesejahteraan')
                                                ->options([
                                                    '01) PKH' => '01) PKH',
                                                    '02) PIP' => '02) PIP',
                                                    '03) Kartu Perlindungan Sosial' => '03) Kartu Perlindungan Sosial',
                                                    '04) Kartu Keluarga Sejahtera' => '04) Kartu Keluarga Sejahtera',
                                                    '05) Kartu Kesehatan' => '05) Kartu Kesehatan',
                                                ])
                                                ->required(),
                                            Forms\Components\TextInput::make('nomor_kartu')->label('Nomor Kartu')->required(),
                                            Forms\Components\TextInput::make('nama_di_kartu')->label('Nama di Kartu'),
                                        ])->columns(3)->defaultItems(0),
                                ]),
                        ]),
                ])->columnSpanFull()->skippable(),
            ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
