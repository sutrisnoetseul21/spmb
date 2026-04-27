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

    protected static ?string $navigationLabel = 'Data Pendaftar';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int $navigationSort = 1;

    protected static ?string $pluralLabel = 'Pendaftaran';

    protected static ?string $modelLabel = 'Pendaftaran';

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

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Group::make([
                    Infolists\Components\Section::make('Informasi Pendaftaran')
                        ->icon('heroicon-m-document-text')
                        ->extraAttributes(['class' => '!bg-sky-50/50 dark:!bg-sky-900/20 !ring-sky-200 dark:!ring-sky-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('no_pendaftaran')->label('No Pendaftaran')->weight('bold')->color('primary'),
                            Infolists\Components\TextEntry::make('tanggal_mendaftar')->label('Tanggal Mendaftar')->date(),
                            Infolists\Components\TextEntry::make('academicYear.nama')->label('Tahun Pelajaran'),
                            Infolists\Components\TextEntry::make('schoolInfo.nama_sekolah')->label('Sekolah Tujuan'),
                            Infolists\Components\TextEntry::make('schoolOfOrigin.nama')->label('Sekolah Asal'),
                            Infolists\Components\TextEntry::make('admissionPath.nama')->label('Jalur Pendaftaran'),
                            Infolists\Components\TextEntry::make('status_seleksi')
                                ->label('Status Seleksi')
                                ->badge()
                                ->color(fn(string $state): string => match ($state) {
                                    'draft' => 'gray',
                                    'verified' => 'warning',
                                    'accepted' => 'success',
                                    'rejected' => 'danger',
                                    'reserve' => 'info',
                                    default => 'gray',
                                }),
                            Infolists\Components\TextEntry::make('createdBy.name')->label('Dibuat Oleh'),
                            Infolists\Components\TextEntry::make('updated_at')->label('Terakhir Diubah')->dateTime(),
                            Infolists\Components\TextEntry::make('catatan_verifikasi')->label('Catatan Verifikasi')->columnSpanFull(),
                            Infolists\Components\TextEntry::make('alasan_cabut_berkas')->label('Alasan Cabut Berkas')->columnSpanFull(),
                        ])->columns(2),

                    Infolists\Components\Section::make('Identitas Siswa')
                        ->icon('heroicon-m-user')
                        ->extraAttributes(['class' => '!bg-fuchsia-50/50 dark:!bg-fuchsia-900/20 !ring-fuchsia-200 dark:!ring-fuchsia-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('nama_lengkap')->label('Nama Lengkap')->weight('bold')->size('lg')->columnSpanFull(),
                            Infolists\Components\TextEntry::make('nisn')->label('NISN'),
                            Infolists\Components\TextEntry::make('nik')->label('NIK'),
                            Infolists\Components\TextEntry::make('no_kk')->label('No KK'),
                            Infolists\Components\TextEntry::make('no_reg_akta')->label('No Registrasi Akta'),
                            Infolists\Components\TextEntry::make('jenis_kelamin')->label('Jenis Kelamin')
                                ->formatStateUsing(fn(string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan'),
                            Infolists\Components\TextEntry::make('tempat_lahir')->label('Tempat Lahir'),
                            Infolists\Components\TextEntry::make('tanggal_lahir')->label('Tanggal Lahir')->date(),
                            Infolists\Components\TextEntry::make('tanggal_terbit_kk')->label('Tanggal Terbit KK')->date(),
                            Infolists\Components\TextEntry::make('jumlah_saudara_kandung')->label('Jumlah Saudara Kandung'),
                            Infolists\Components\TextEntry::make('anak_ke')->label('Anak Ke'),
                        ])->columns(2),

                    Infolists\Components\Section::make('Alamat dan Kontak')
                        ->icon('heroicon-m-map-pin')
                        ->extraAttributes(['class' => '!bg-amber-50/50 dark:!bg-amber-900/20 !ring-amber-200 dark:!ring-amber-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('alamat_jalan')->label('Alamat Jalan')->columnSpanFull(),
                            Infolists\Components\TextEntry::make('dusun')->label('Dusun'),
                            Infolists\Components\TextEntry::make('rt')->label('RT'),
                            Infolists\Components\TextEntry::make('rw')->label('RW'),
                            Infolists\Components\TextEntry::make('kodepos')->label('Kode Pos'),
                            Infolists\Components\TextEntry::make('desa_kelurahan')->label('Desa/Kelurahan'),
                            Infolists\Components\TextEntry::make('kecamatan')->label('Kecamatan'),
                            Infolists\Components\TextEntry::make('kabupaten_kota')->label('Kabupaten/Kota'),
                            Infolists\Components\TextEntry::make('provinsi')->label('Provinsi'),
                            Infolists\Components\TextEntry::make('tempat_tinggal')->label('Tempat Tinggal'),
                            Infolists\Components\TextEntry::make('mode_transportasi')->label('Mode Transportasi'),
                            Infolists\Components\TextEntry::make('no_hp_ortu')->label('No HP Ortu'),
                            Infolists\Components\TextEntry::make('no_telp_rumah')->label('No Telp Rumah'),
                            Infolists\Components\TextEntry::make('email')->label('Email'),
                            Infolists\Components\TextEntry::make('koordinat_lintang')->label('Koordinat')
                                ->formatStateUsing(fn($record) => "{$record->koordinat_lintang}, {$record->koordinat_bujur}"),
                        ])->columns(3),
                        
                    Infolists\Components\Section::make('Data Periodik')
                        ->icon('heroicon-m-clock')
                        ->extraAttributes(['class' => '!bg-violet-50/50 dark:!bg-violet-900/20 !ring-violet-200 dark:!ring-violet-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('tinggi_badan')->label('Tinggi Badan')->suffix(' cm'),
                            Infolists\Components\TextEntry::make('berat_badan')->label('Berat Badan')->suffix(' kg'),
                            Infolists\Components\TextEntry::make('lingkar_kepala')->label('Lingkar Kepala')->suffix(' cm'),
                            Infolists\Components\TextEntry::make('jarak_sekolah_meter')->label('Jarak ke Sekolah')->suffix(' m'),
                            Infolists\Components\TextEntry::make('waktu_tempuh_menit')->label('Waktu Tempuh')->suffix(' menit'),
                        ])->columns(3),

                    Infolists\Components\Section::make('Bantuan Pendidikan')
                        ->icon('heroicon-m-banknotes')
                        ->extraAttributes(['class' => '!bg-emerald-50/50 dark:!bg-emerald-900/20 !ring-emerald-200 dark:!ring-emerald-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('punya_kip')->label('Punya KIP')->formatStateUsing(fn($state) => $state ? 'Ya' : 'Tidak'),
                            Infolists\Components\TextEntry::make('nomor_kip')->label('Nomor KIP'),
                            Infolists\Components\TextEntry::make('penerima_kip')->label('Masih Menerima PIP/KIP')->formatStateUsing(fn($state) => $state ? 'Ya' : 'Tidak'),
                            Infolists\Components\TextEntry::make('alasan_menolak_pip')->label('Alasan Menolak PIP'),
                        ])->columns(2),

                    Infolists\Components\Section::make('Data Orang Tua dan Wali')
                        ->icon('heroicon-m-users')
                        ->extraAttributes(['class' => '!bg-rose-50/50 dark:!bg-rose-900/20 !ring-rose-200 dark:!ring-rose-800'])
                        ->schema([
                            Infolists\Components\Fieldset::make('Ayah Kandung')
                                ->relationship('parent')
                                ->schema([
                                    Infolists\Components\TextEntry::make('nama_ayah')->label('Nama'),
                                    Infolists\Components\TextEntry::make('nik_ayah')->label('NIK'),
                                    Infolists\Components\TextEntry::make('tahun_lahir_ayah')->label('Tahun Lahir'),
                                    Infolists\Components\TextEntry::make('pendidikan_ayah')->label('Pendidikan'),
                                    Infolists\Components\TextEntry::make('pekerjaan_ayah')->label('Pekerjaan'),
                                    Infolists\Components\TextEntry::make('penghasilan_ayah')->label('Penghasilan'),
                                ])->columns(2),
                            Infolists\Components\Fieldset::make('Ibu Kandung')
                                ->relationship('parent')
                                ->schema([
                                    Infolists\Components\TextEntry::make('nama_ibu')->label('Nama'),
                                    Infolists\Components\TextEntry::make('nik_ibu')->label('NIK'),
                                    Infolists\Components\TextEntry::make('tahun_lahir_ibu')->label('Tahun Lahir'),
                                    Infolists\Components\TextEntry::make('pendidikan_ibu')->label('Pendidikan'),
                                    Infolists\Components\TextEntry::make('pekerjaan_ibu')->label('Pekerjaan'),
                                    Infolists\Components\TextEntry::make('penghasilan_ibu')->label('Penghasilan'),
                                ])->columns(2),
                            Infolists\Components\Fieldset::make('Wali')
                                ->relationship('parent')
                                ->schema([
                                    Infolists\Components\TextEntry::make('nama_wali')->label('Nama'),
                                    Infolists\Components\TextEntry::make('nik_wali')->label('NIK'),
                                    Infolists\Components\TextEntry::make('tahun_lahir_wali')->label('Tahun Lahir'),
                                    Infolists\Components\TextEntry::make('pendidikan_wali')->label('Pendidikan'),
                                    Infolists\Components\TextEntry::make('pekerjaan_wali')->label('Pekerjaan'),
                                    Infolists\Components\TextEntry::make('penghasilan_wali')->label('Penghasilan'),
                                ])->columns(2),
                        ]),
                        
                    Infolists\Components\Section::make('Nilai dan Prestasi')
                        ->icon('heroicon-m-academic-cap')
                        ->extraAttributes(['class' => '!bg-cyan-50/50 dark:!bg-cyan-900/20 !ring-cyan-200 dark:!ring-cyan-800'])
                        ->schema([
                            Infolists\Components\TextEntry::make('grade.rata_rata_rapor')->label('Rata-rata Rapor'),
                            Infolists\Components\TextEntry::make('grade.nilai_tka_mtk')->label('TKA Matematika'),
                            Infolists\Components\TextEntry::make('grade.nilai_tka_bindo')->label('TKA B.Indonesia'),
                            Infolists\Components\TextEntry::make('grade.skor_prestasi')->label('Skor Prestasi'),
                            Infolists\Components\TextEntry::make('grade.skor_akhir')->label('Skor Akhir')->weight('bold')->color('primary'),
                            
                            Infolists\Components\RepeatableEntry::make('achievements')
                                ->label('Daftar Prestasi')
                                ->schema([
                                    Infolists\Components\TextEntry::make('nama_lomba')->label('Nama Lomba'),
                                    Infolists\Components\TextEntry::make('tingkat')->label('Tingkat'),
                                    Infolists\Components\TextEntry::make('tahun')->label('Tahun'),
                                    Infolists\Components\TextEntry::make('peringkat')->label('Peringkat'),
                                    Infolists\Components\TextEntry::make('skor')->label('Skor'),
                                ])->columns(5)->columnSpanFull(),
                        ])->columns(5),
                        
                    Infolists\Components\Section::make('Dokumen dan Kartu Bantuan')
                        ->icon('heroicon-m-folder')
                        ->extraAttributes(['class' => '!bg-indigo-50/50 dark:!bg-indigo-900/20 !ring-indigo-200 dark:!ring-indigo-800'])
                        ->schema([
                            Infolists\Components\RepeatableEntry::make('documents')
                                ->label('Berkas Dokumen')
                                ->schema([
                                    Infolists\Components\TextEntry::make('jenis_dokumen')->label('Jenis'),
                                    Infolists\Components\TextEntry::make('status')->label('Status')->formatStateUsing(fn($state) => ucfirst($state ?? '')),
                                    Infolists\Components\Group::make([
                                        Infolists\Components\ImageEntry::make('file_path_image')
                                            ->state(fn ($record) => $record->file_path)
                                            ->label('Preview')
                                            ->hidden(fn ($state) => !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $state ?? ''))
                                            ->height(60)
                                            ->url(fn($state) => filled($state) ? \Illuminate\Support\Facades\Storage::disk('public')->url($state) : null)
                                            ->openUrlInNewTab(),
                                        Infolists\Components\TextEntry::make('file_path')->label('Aksi')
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
                                    Infolists\Components\TextEntry::make('jenis')->label('Jenis'),
                                    Infolists\Components\TextEntry::make('nomor_kartu')->label('Nomor Kartu'),
                                    Infolists\Components\TextEntry::make('nama_di_kartu')->label('Nama di Kartu'),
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
                                    Forms\Components\Select::make('school_info_id')
                                        ->label('Sekolah Tujuan')
                                        ->relationship('schoolInfo', 'nama_sekolah')
                                        ->default(fn () => auth()->user()->school_info_id)
                                        ->required()
                                        ->disabled(fn () => auth()->user()->school_info_id !== null)
                                        ->dehydrated()
                                        ->live()
                                        ->afterStateUpdated(fn ($set) => $set('admission_path_id', null)),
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
                                        ->required(),
                                ]),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('no_pendaftaran')
                                        ->label('No Pendaftaran')
                                        ->helperText('Diisi manual oleh Panitia Seleksi/Verifikator.')
                                        ->maxLength(20)
                                        ->unique(ignoreRecord: true, modifyRuleUsing: fn (\Illuminate\Validation\Rules\Unique $rule, Forms\Get $get) => $rule->where('school_info_id', $get('school_info_id'))),
                                    Forms\Components\DatePicker::make('tanggal_mendaftar')
                                        ->label('Tanggal Mendaftar')
                                        ->default(now())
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
                                            Forms\Components\TextInput::make('tahun')->numeric()->label('Tahun'),
                                            Forms\Components\Select::make('peringkat')->options(['Juara 1' => 'Juara 1', 'Juara 2' => 'Juara 2', 'Juara 3' => 'Juara 3', 'Harapan' => 'Harapan']),
                                            Forms\Components\TextInput::make('skor')
                                                ->label('Skor')
                                                ->numeric()
                                                ->default(0)
                                                ->live(onBlur: true),
                                        ])
                                        ->columns(3)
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
                                                ->downloadable()
                                                ->required(),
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
                Tables\Columns\TextColumn::make('schoolInfo.nama_sekolah')
                    ->label('Sekolah Tujuan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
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
                    }),
                Tables\Columns\TextColumn::make('no_hp_ortu')
                    ->label('No HP'),
                Tables\Columns\TextColumn::make('tanggal_mendaftar')
                    ->label('Tgl Daftar')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_info_id')
                    ->label('Sekolah Tujuan')
                    ->relationship('schoolInfo', 'nama_sekolah')
                    ->visible(fn () => auth()->user()->school_info_id === null),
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
