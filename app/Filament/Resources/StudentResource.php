<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationLabel = 'Data Calon Siswa Baru';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int $navigationSort = 1;

    protected static ?string $pluralLabel = 'Data Calon Siswa Baru';

    protected static ?string $modelLabel = 'Calon Siswa Baru';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

        // Multi-tenancy: Filter by school
        if ($user->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        // Academic Year: Default to active year
        if ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }

        return $query;
    }

    protected static function boxedEntry(string $name, string $extraClasses = ''): Infolists\Components\TextEntry
    {
        return Infolists\Components\TextEntry::make($name)
            ->placeholder('-')
            ->extraAttributes([
                'class' => trim('rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm ' . $extraClasses),
            ]);
    }

    protected static function featuredEntry(string $name): Infolists\Components\TextEntry
    {
        return static::boxedEntry($name, 'border-amber-300 bg-gradient-to-br from-amber-50 to-orange-50 shadow-amber-100');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Group::make([
                    Infolists\Components\Section::make('Informasi Pendaftaran')
                        ->icon('heroicon-m-document-text')
                        ->extraAttributes(['class' => '!bg-sky-50/50 dark:!bg-sky-900/20 !ring-sky-200 dark:!ring-sky-800'])
                        ->schema([
                            static::featuredEntry('no_pendaftaran')->label('No Pendaftaran')->weight('bold')->color('primary'),
                            static::boxedEntry('tanggal_mendaftar')->label('Tanggal Mendaftar')->date(),
                            static::boxedEntry('academicYear.nama')->label('Tahun Pelajaran'),
                            static::boxedEntry('schoolInfo.nama_sekolah')->label('Sekolah Tujuan'),
                            static::boxedEntry('schoolOfOrigin.nama')->label('Sekolah Asal'),
                            static::boxedEntry('admissionPath.nama')->label('Jalur Pendaftaran'),
                            static::boxedEntry('status_seleksi')
                                ->label('Status Seleksi')
                                ->badge()
                                ->color(fn(string $state): string => match ($state) {
                                    'draft' => 'gray',
                                    'verified' => 'warning',
                                    'accepted' => 'success',
                                    'rejected' => 'danger',
                                    'reserve' => 'info',
                                    'withdrawn' => 'danger',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn (string $state): string => match ($state) {
                                    'draft' => 'Draft',
                                    'verified' => 'Terverifikasi',
                                    'accepted' => 'Diterima',
                                    'rejected' => 'Ditolak',
                                    'reserve' => 'Cadangan',
                                    'withdrawn' => 'Cabut Berkas',
                                    default => $state,
                                }),
                            static::boxedEntry('createdBy.name')->label('Dibuat Oleh'),
                            static::boxedEntry('updated_at')->label('Terakhir Diubah')->dateTime(),
                            static::boxedEntry('catatan_verifikasi')->label('Catatan Verifikasi')->columnSpanFull(),
                            static::boxedEntry('alasan_cabut_berkas')->label('Alasan Cabut Berkas')->columnSpanFull(),
                        ])->columns(2),

                    Infolists\Components\Section::make('Identitas Siswa')
                        ->icon('heroicon-m-user')
                        ->extraAttributes(['class' => '!bg-fuchsia-50/50 dark:!bg-fuchsia-900/20 !ring-fuchsia-200 dark:!ring-fuchsia-800'])
                        ->schema([
                            static::featuredEntry('nama_lengkap')->label('Nama Lengkap')->weight('bold')->size('lg')->columnSpanFull(),
                            static::boxedEntry('nisn')->label('NISN'),
                            static::boxedEntry('nik')->label('NIK'),
                            static::boxedEntry('no_kk')->label('No KK'),
                            static::boxedEntry('no_reg_akta')->label('No Registrasi Akta'),
                            static::boxedEntry('jenis_kelamin')->label('Jenis Kelamin')
                                ->formatStateUsing(fn(string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                            static::boxedEntry('tempat_lahir')->label('Tempat Lahir'),
                            static::boxedEntry('tanggal_lahir')->label('Tanggal Lahir')->date(),
                            static::boxedEntry('tanggal_terbit_kk')->label('Tanggal Terbit KK')->date(),
                            static::boxedEntry('jumlah_saudara_kandung')->label('Jumlah Saudara Kandung'),
                            static::boxedEntry('anak_ke')->label('Anak Ke'),
                        ])->columns(2),

                    Infolists\Components\Section::make('Alamat dan Kontak')
                        ->icon('heroicon-m-map-pin')
                        ->extraAttributes(['class' => '!bg-amber-50/50 dark:!bg-amber-900/20 !ring-amber-200 dark:!ring-amber-800'])
                        ->schema([
                            static::boxedEntry('alamat_jalan')->label('Alamat Jalan')->columnSpanFull(),
                            static::boxedEntry('dusun')->label('Dusun'),
                            static::boxedEntry('rt')->label('RT'),
                            static::boxedEntry('rw')->label('RW'),
                            static::boxedEntry('kodepos')->label('Kode Pos'),
                            static::boxedEntry('desa_kelurahan')->label('Desa/Kelurahan'),
                            static::boxedEntry('kecamatan')->label('Kecamatan'),
                            static::boxedEntry('kabupaten_kota')->label('Kabupaten/Kota'),
                            static::boxedEntry('provinsi')->label('Provinsi'),
                            static::boxedEntry('tempat_tinggal')->label('Tempat Tinggal'),
                            static::boxedEntry('mode_transportasi')->label('Mode Transportasi'),
                            static::boxedEntry('no_hp_ortu')->label('No HP Ortu'),
                            static::boxedEntry('no_telp_rumah')->label('No Telp Rumah'),
                            static::boxedEntry('email')->label('Email'),
                            static::boxedEntry('koordinat_lintang')->label('Koordinat')
                                ->formatStateUsing(fn($record) => "{$record->koordinat_lintang}, {$record->koordinat_bujur}"),
                        ])->columns(3),
                        
                    Infolists\Components\Section::make('Data Periodik')
                        ->icon('heroicon-m-clock')
                        ->extraAttributes(['class' => '!bg-violet-50/50 dark:!bg-violet-900/20 !ring-violet-200 dark:!ring-violet-800'])
                        ->schema([
                            static::boxedEntry('tinggi_badan')->label('Tinggi Badan')->suffix(' cm'),
                            static::boxedEntry('berat_badan')->label('Berat Badan')->suffix(' kg'),
                            static::boxedEntry('lingkar_kepala')->label('Lingkar Kepala')->suffix(' cm'),
                            static::boxedEntry('jarak_sekolah_meter')->label('Jarak ke Sekolah')->suffix(' m'),
                            static::boxedEntry('waktu_tempuh_menit')->label('Waktu Tempuh')->suffix(' menit'),
                        ])->columns(3),

                    Infolists\Components\Section::make('Bantuan Pendidikan')
                        ->icon('heroicon-m-banknotes')
                        ->extraAttributes(['class' => '!bg-emerald-50/50 dark:!bg-emerald-900/20 !ring-emerald-200 dark:!ring-emerald-800'])
                        ->schema([
                            static::boxedEntry('punya_kip')->label('Punya KIP')->formatStateUsing(fn($state) => $state ? 'Ya' : 'Tidak'),
                            static::boxedEntry('nomor_kip')->label('Nomor KIP'),
                            static::boxedEntry('penerima_kip')->label('Masih Menerima PIP/KIP')->formatStateUsing(fn($state) => $state ? 'Ya' : 'Tidak'),
                            static::boxedEntry('alasan_menolak_pip')->label('Alasan Menolak PIP'),
                        ])->columns(2),

                    Infolists\Components\Section::make('Data Orang Tua dan Wali')
                        ->icon('heroicon-m-users')
                        ->extraAttributes(['class' => '!bg-rose-50/50 dark:!bg-rose-900/20 !ring-rose-200 dark:!ring-rose-800'])
                        ->schema([
                            Infolists\Components\Fieldset::make('Ayah Kandung')
                                ->relationship('parent')
                                ->schema([
                                    static::boxedEntry('nama_ayah')->label('Nama'),
                                    static::boxedEntry('nik_ayah')->label('NIK'),
                                    static::boxedEntry('tahun_lahir_ayah')->label('Tahun Lahir'),
                                    static::boxedEntry('pendidikan_ayah')->label('Pendidikan'),
                                    static::boxedEntry('pekerjaan_ayah')->label('Pekerjaan'),
                                    static::boxedEntry('penghasilan_ayah')->label('Penghasilan'),
                                ])->columns(2),
                            Infolists\Components\Fieldset::make('Ibu Kandung')
                                ->relationship('parent')
                                ->schema([
                                    static::boxedEntry('nama_ibu')->label('Nama'),
                                    static::boxedEntry('nik_ibu')->label('NIK'),
                                    static::boxedEntry('tahun_lahir_ibu')->label('Tahun Lahir'),
                                    static::boxedEntry('pendidikan_ibu')->label('Pendidikan'),
                                    static::boxedEntry('pekerjaan_ibu')->label('Pekerjaan'),
                                    static::boxedEntry('penghasilan_ibu')->label('Penghasilan'),
                                ])->columns(2),
                            Infolists\Components\Fieldset::make('Wali')
                                ->relationship('parent')
                                ->schema([
                                    static::boxedEntry('nama_wali')->label('Nama'),
                                    static::boxedEntry('nik_wali')->label('NIK'),
                                    static::boxedEntry('tahun_lahir_wali')->label('Tahun Lahir'),
                                    static::boxedEntry('pendidikan_wali')->label('Pendidikan'),
                                    static::boxedEntry('pekerjaan_wali')->label('Pekerjaan'),
                                    static::boxedEntry('penghasilan_wali')->label('Penghasilan'),
                                ])->columns(2),
                        ]),
                        
                    Infolists\Components\Section::make('Nilai dan Prestasi')
                        ->icon('heroicon-m-academic-cap')
                        ->extraAttributes(['class' => '!bg-cyan-50/50 dark:!bg-cyan-900/20 !ring-cyan-200 dark:!ring-cyan-800'])
                        ->schema([
                            static::boxedEntry('grade.rata_rata_rapor')->label('Rata-rata Rapor'),
                            static::boxedEntry('grade.nilai_tka_mtk')->label('TKA Matematika'),
                            static::boxedEntry('grade.nilai_tka_bindo')->label('TKA B.Indonesia'),
                            static::boxedEntry('grade.skor_prestasi')->label('Skor Prestasi'),
                            static::featuredEntry('grade.skor_akhir')->label('Skor Akhir')->weight('bold')->color('primary'),
                            
                            Infolists\Components\RepeatableEntry::make('achievements')
                                ->label('Daftar Prestasi')
                                ->schema([
                                    static::boxedEntry('nama_lomba')->label('Nama Lomba'),
                                    static::boxedEntry('tingkat')->label('Tingkat'),
                                    static::boxedEntry('tahun')->label('Tahun'),
                                    static::boxedEntry('peringkat')->label('Peringkat'),
                                    static::boxedEntry('skor')->label('Skor'),
                                ])->columns(5)->columnSpanFull(),
                        ])->columns(5),
                        
                    Infolists\Components\Section::make('Dokumen dan Kartu Bantuan')
                        ->icon('heroicon-m-folder')
                        ->extraAttributes(['class' => '!bg-indigo-50/50 dark:!bg-indigo-900/20 !ring-indigo-200 dark:!ring-indigo-800'])
                        ->schema([
                            Infolists\Components\RepeatableEntry::make('documents')
                                ->label('Berkas Dokumen')
                                ->schema([
                                    static::boxedEntry('jenis_dokumen')->label('Jenis'),
                                    static::boxedEntry('status')->label('Status')->formatStateUsing(fn($state) => ucfirst($state ?? '')),
                                    Infolists\Components\Group::make([
                                        Infolists\Components\ImageEntry::make('file_path_image')
                                            ->state(fn ($record) => $record->file_path)
                                            ->label('Preview')
                                            ->hidden(fn ($state) => !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $state ?? ''))
                                            ->height(60)
                                            ->url(fn($state) => filled($state) ? \Illuminate\Support\Facades\Storage::disk('public')->url($state) : null)
                                            ->openUrlInNewTab(),
                                        static::boxedEntry('file_path')->label('Aksi')
                                            ->formatStateUsing(fn($state) => filled($state) ? 'Lihat/Buka File' : '-')
                                            ->url(fn($state) => filled($state) ? \Illuminate\Support\Facades\Storage::disk('public')->url($state) : null)
                                            ->openUrlInNewTab()
                                            ->icon('heroicon-m-arrow-top-right-on-square')
                                            ->color('primary'),
                                    ]),
                                ])->columns(3)->columnSpan(1),
                            Infolists\Components\RepeatableEntry::make('welfares')
                                ->label('Kartu Bantuan Lainnya')
                                ->schema([
                                    static::boxedEntry('jenis')->label('Jenis'),
                                    static::boxedEntry('nomor_kartu')->label('Nomor Kartu'),
                                    static::boxedEntry('nama_di_kartu')->label('Nama di Kartu'),
                                ])->columns(3)->columnSpan(1),
                        ])->columns(2),

                ])->columnSpanFull()
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    // STEP 1: INFORMASI PENDAFTARAN
                    Forms\Components\Section::make('Informasi Pendaftaran')
                        ->icon('heroicon-m-document-text')
                        ->extraAttributes(['class' => '!bg-sky-50/50 dark:!bg-sky-900/20 !ring-sky-200 dark:!ring-sky-800'])
                        ->schema([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Hidden::make('school_info_id')
                                        ->default(fn () => \App\Models\SchoolInfo::first()?->id ?? 1)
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
                                        ->required(),
                                    Forms\Components\Select::make('school_of_origin_id')
                                        ->label('Sekolah Asal (SD/MI)')
                                        ->relationship('schoolOfOrigin', 'nama', function (Builder $query, Forms\Get $get) {
                                            $schoolId = $get('school_info_id') ?? auth()->user()->school_info_id;
                                            if ($schoolId) {
                                                $query->where('school_info_id', $schoolId);
                                            }
                                        })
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
                            Forms\Components\Textarea::make('catatan_verifikasi')
                                ->label('Catatan Verifikasi')
                                ->columnSpanFull()
                                ->hidden(fn (string $operation): bool => $operation === 'create')
                                ->visible(fn() => auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])),
                            Forms\Components\Hidden::make('created_by')
                                ->default(fn() => auth()->id()),
                        ]),

                    // STEP 2: IDENTITAS DIRI
                    Forms\Components\Section::make('Identitas Diri')
                        ->icon('heroicon-m-user')
                        ->extraAttributes(['class' => '!bg-fuchsia-50/50 dark:!bg-fuchsia-900/20 !ring-fuchsia-200 dark:!ring-fuchsia-800'])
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
                    Forms\Components\Section::make('Alamat & Kontak')
                        ->icon('heroicon-m-map-pin')
                        ->extraAttributes(['class' => '!bg-amber-50/50 dark:!bg-amber-900/20 !ring-amber-200 dark:!ring-amber-800'])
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
                        ]),

                    // STEP 4: DATA ORANG TUA
                    Forms\Components\Section::make('Data Orang Tua')
                        ->icon('heroicon-m-users')
                        ->extraAttributes(['class' => '!bg-rose-50/50 dark:!bg-rose-900/20 !ring-rose-200 dark:!ring-rose-800'])
                        ->schema([
                            Forms\Components\Group::make()
                                ->relationship('parent')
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
                                            Forms\Components\TextInput::make('tahun_lahir_wali')->label('Thn Lahir')->numeric()->minValue(1940)->maxValue(now()->year - 20)->nullable()->validationMessages(['min' => 'Tahun lahir minimal 1940', 'max' => 'Tahun lahir maksimal ' . (now()->year - 20)]),
                                            Forms\Components\Select::make('pendidikan_wali')->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'S1' => 'S1'])->label('Pendidikan'),
                                            Forms\Components\Select::make('pekerjaan_wali')->options(['PNS' => 'PNS', 'Wiraswasta' => 'Wiraswasta', 'Lainnya' => 'Lainnya'])->label('Pekerjaan'),
                                            Forms\Components\Select::make('penghasilan_wali')->options(['<500k' => '< 500rb', '>2m' => '> 2jt'])->label('Penghasilan'),
                                        ])->columns(2),
                                ]),
                        ]),

                    // STEP 5: DATA PERIODIK
                    Forms\Components\Section::make('Data Periodik')
                        ->icon('heroicon-m-clock')
                        ->extraAttributes(['class' => '!bg-violet-50/50 dark:!bg-violet-900/20 !ring-violet-200 dark:!ring-violet-800'])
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
                    Forms\Components\Section::make('Nilai & Prestasi')
                        ->icon('heroicon-m-academic-cap')
                        ->extraAttributes(['class' => '!bg-cyan-50/50 dark:!bg-cyan-900/20 !ring-cyan-200 dark:!ring-cyan-800'])
                        ->schema([
                            Forms\Components\Fieldset::make('Nilai Rapor & TKA')
                                ->relationship('grade')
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
                                            Forms\Components\TextInput::make('tahun')->numeric()->label('Tahun')->minValue(1940)->maxValue(now()->year)->validationMessages(['min' => 'Tahun minimal 1940', 'max' => 'Tahun tidak boleh melebihi tahun sekarang']),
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
                                            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
                                            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

                                            $rapor = (float)($get('grade.rata_rata_rapor') ?? 0) * ($bobotRapot / 100);
                                            $tka = (float)($get('grade.nilai_tka') ?? 0) * ($bobotTka / 100);

                                            $set('grade.skor_akhir', $rapor + $tka + $skorPrestasi);
                                        }),
                                ]),
                        ]),

                    // STEP 7: DOKUMEN & BANTUAN
                    Forms\Components\Section::make('Dokumen & Bantuan')
                        ->icon('heroicon-m-folder')
                        ->extraAttributes(['class' => '!bg-indigo-50/50 dark:!bg-indigo-900/20 !ring-indigo-200 dark:!ring-indigo-800'])
                        ->schema([
                            Forms\Components\Fieldset::make('Upload Dokumen')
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

                            Forms\Components\Fieldset::make('Keanggotaan PIP/KIP')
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

                            Forms\Components\Fieldset::make('Kesejahteraan Peserta Didik')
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
                ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_pendaftaran')
                    ->label('No Pendaftaran')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('schoolInfo.nama_sekolah')
                //     ->label('Sekolah Tujuan')
                //     ->searchable()
                //     ->sortable()
                //     ->toggleable(),
                Tables\Columns\TextColumn::make('admissionPath.nama')
                    ->label('Jalur')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('L/P'),
                Tables\Columns\TextColumn::make('status_seleksi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'verified' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'reserve' => 'info',
                        'withdrawn' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'verified' => 'Terverifikasi',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                        'reserve' => 'Cadangan',
                        'withdrawn' => 'Cabut Berkas',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('no_hp_ortu')
                    ->label('No HP'),
                Tables\Columns\TextColumn::make('tanggal_mendaftar')
                    ->label('Tgl Daftar')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Dibuat Oleh')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tables\Filters\SelectFilter::make('school_info_id')
                //     ->label('Sekolah Tujuan')
                //     ->relationship('schoolInfo', 'nama_sekolah')
                //     ->visible(fn () => auth()->user()->school_info_id === null),
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Tahun Pelajaran')
                    ->relationship('academicYear', 'nama'),
                Tables\Filters\SelectFilter::make('admission_path_id')
                    ->label('Jalur')
                    ->options(function () {
                        $user = auth()->user();
                        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                        $query = \App\Models\AdmissionPath::query();

                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        }

                        if ($activeYear) {
                            $query->where('academic_year_id', $activeYear->id);
                        }

                        return $query->where('status', true)->pluck('nama', 'id')->toArray();
                    }),
                Tables\Filters\SelectFilter::make('status_seleksi')
                    ->options([
                        'draft' => 'Draft',
                        'verified' => 'Verified',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordAction(Tables\Actions\ViewAction::class)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->modalWidth('7xl')
                        ->extraModalFooterActions([
                            Tables\Actions\Action::make('print_pdf')
                                ->label('Cetak PDF')
                                ->icon('heroicon-o-printer')
                                ->color('success')
                                ->url(fn (Student $record): string => route('admin.students.print', $record))
                                ->openUrlInNewTab(),
                            Tables\Actions\EditAction::make(),
                            Tables\Actions\DeleteAction::make(),
                        ]),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->paginated(false)
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Relations moved to Wizard
        ];
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        $user = auth()->user();
        if ($user->hasRole('input_peserta')) {
            return (int) $record->created_by === (int) $user->id;
        }
        return true;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        $user = auth()->user();
        if ($user->hasRole('input_peserta')) {
            return (int) $record->created_by === (int) $user->id;
        }
        return true;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'create_v2' => Pages\CreateStudentV2::route('/create-v2'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
