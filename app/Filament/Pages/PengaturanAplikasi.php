<?php

namespace App\Filament\Pages;

use App\Models\AppSetting;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class PengaturanAplikasi extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Aplikasi';
    protected static ?string $navigationGroup = 'Pengaturan PPDB';
    protected static ?int    $navigationSort  = 4;
    protected static ?string $title           = 'Pengaturan Aplikasi & Antarmuka';

    protected static string $view = 'filament.pages.pengaturan-aplikasi';

    public ?array $data = [];

    // Keys yang disimpan sebagai JSON (array/repeater)
    protected array $jsonKeys = ['info_jadwal', 'home_hero_slides'];

    public function mount(): void
    {
        $settings = AppSetting::pluck('value', 'key')->toArray();

        // Decode JSON fields
        foreach ($this->jsonKeys as $key) {
            if (isset($settings[$key])) {
                $decoded = json_decode($settings[$key], true);
                $settings[$key] = is_array($decoded) ? $decoded : [];
            }
        }

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Pengaturan')
                    ->tabs([
                        Tabs\Tab::make('Umum')
                            ->schema([
                                TextInput::make('site_name')
                                    ->label('Nama Aplikasi / Nama Sekolah')
                                    ->placeholder('Misal: SMP Negeri 3 Kedungreja')
                                    ->required(),
                            ]),
                        Tabs\Tab::make('Media (Logo)')
                            ->schema([
                                FileUpload::make('site_logo')
                                    ->label('Logo Header Admin & Dashboard')
                                    ->image()
                                    ->directory('settings'),
                            ]),
                        Tabs\Tab::make('Tema Admin')
                            ->schema([
                                ColorPicker::make('primary_color')
                                    ->label('Warna Utama Admin (Primary Color)')
                                    ->default('#f59e0b'),
                            ]),
                        Tabs\Tab::make('Tampilan Home')
                            ->schema([
                                Repeater::make('home_hero_slides')
                                    ->label('Slider Hero (Gambar & Teks)')
                                    ->schema([
                                        FileUpload::make('image')
                                            ->label('Gambar Latar')
                                            ->image()
                                            ->directory('settings/home')
                                            ->required(),
                                        TextInput::make('welcome_text')
                                            ->label('Teks Kecil Atas')
                                            ->default('Selamat Datang'),
                                        TextInput::make('main_title')
                                            ->label('Judul Utama')
                                            ->default('Sistem Penerimaan Murid Baru (SPMB)'),
                                        TextInput::make('subtitle')
                                            ->label('Sub Judul (Tahun)')
                                            ->default('Tahun 2026'),
                                        TextInput::make('school_name')
                                            ->label('Nama Sekolah')
                                            ->default(fn() => AppSetting::where('key', 'site_name')->first()?->value ?? 'SMP Negeri 3 Kedungreja'),
                                    ])
                                    ->addActionLabel('+ Tambah Slide Baru')
                                    ->collapsible()
                                    ->reorderable()
                                    ->defaultItems(1),
                                
                                Textarea::make('home_marquee_text')
                                    ->label('Teks Info Terkini (Berjalan)')
                                    ->placeholder('Misal: Pendaftaran Calon Peserta Didik Baru Tahun Pelajaran 2026/2027 telah dibuka...')
                                    ->rows(3)
                                    ->default('Pendaftaran Calon Peserta Didik Baru telah dibuka. Silakan lengkapi berkas Anda sesuai jadwal yang telah ditentukan.'),

                                Section::make('Tombol Hero')
                                    ->description('Atur teks dan tujuan link untuk tombol yang ada di bagian Hero.')
                                    ->schema([
                                        TextInput::make('home_hero_btn1_text')
                                            ->label('Teks Tombol 1')
                                            ->default('Informasi')
                                            ->required(),
                                        TextInput::make('home_hero_btn1_link')
                                            ->label('Link Tombol 1')
                                            ->placeholder('Contoh: /informasi')
                                            ->default('/informasi')
                                            ->required(),
                                        TextInput::make('home_hero_btn2_text')
                                            ->label('Teks Tombol 2')
                                            ->default('Kuota Pendaftaran')
                                            ->required(),
                                        TextInput::make('home_hero_btn2_link')
                                            ->label('Link Tombol 2')
                                            ->placeholder('Contoh: /kuota-pendaftaran')
                                            ->default('/kuota-pendaftaran')
                                            ->required(),
                                    ])->columns(2),
                            ]),
                        Tabs\Tab::make('Halaman Informasi')
                            ->schema([
                                TextInput::make('informasi_judul')
                                    ->label('Judul Halaman Informasi')
                                    ->placeholder('Misal: Informasi Penting SPMB 2026')
                                    ->default('Informasi Penting SPMB'),

                                Section::make('1️⃣ Alur dan Jadwal Pendaftaran')
                                    ->description('Isi tabel jadwal kegiatan PPDB. Klik tombol "+ Tambah Baris" untuk menambah baris baru.')
                                    ->schema([
                                        Repeater::make('info_jadwal')
                                            ->label('')
                                            ->schema([
                                                TextInput::make('kegiatan')
                                                    ->label('Kegiatan')
                                                    ->required()
                                                    ->placeholder('Misal: Pendaftaran dan Unggah Berkas Online'),
                                                TextInput::make('tanggal')
                                                    ->label('Tanggal Pelaksanaan')
                                                    ->required()
                                                    ->placeholder('Misal: 1 Juni - 10 Juni 2026'),
                                            ])
                                            ->columns(2)
                                            ->addActionLabel('+ Tambah Baris Jadwal')
                                            ->reorderable()
                                            ->collapsible()
                                            ->defaultItems(0),
                                    ]),

                                Section::make('2️⃣ Persyaratan Umum Calon Peserta Didik Baru')
                                    ->description('Gunakan bullet list untuk setiap poin persyaratan.')
                                    ->schema([
                                        RichEditor::make('info_persyaratan')
                                            ->label('')
                                            ->toolbarButtons([
                                                'bold', 'italic', 'underline',
                                                'bulletList', 'orderedList',
                                                'link', 'blockquote',
                                                'redo', 'undo',
                                            ])
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('3️⃣ Jalur Pendaftaran yang Dibuka')
                                    ->description('Jelaskan masing-masing jalur dan kuotanya.')
                                    ->schema([
                                        RichEditor::make('info_jalur')
                                            ->label('')
                                            ->toolbarButtons([
                                                'bold', 'italic', 'underline',
                                                'bulletList', 'orderedList',
                                                'link', 'blockquote',
                                                'redo', 'undo',
                                            ])
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('4️⃣ Prosedur Pendaftaran Online')
                                    ->description('Tuliskan langkah-langkah pendaftaran. Gunakan ordered list (1, 2, 3...).')
                                    ->schema([
                                        RichEditor::make('info_prosedur')
                                            ->label('')
                                            ->toolbarButtons([
                                                'bold', 'italic', 'underline',
                                                'bulletList', 'orderedList',
                                                'link', 'blockquote',
                                                'redo', 'undo',
                                            ])
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('📌 Catatan Penting')
                                    ->schema([
                                        Textarea::make('info_catatan')
                                            ->label('Catatan / Peringatan untuk calon peserta')
                                            ->placeholder('Misal: Seluruh proses pendaftaran dilakukan secara online. Pastikan koneksi internet Anda stabil...')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // 1. Proses Kompresi Gambar sebelum simpan ke DB
        $this->compressSettingsImages($data);

        foreach ($data as $key => $value) {
            // JSON encode array/repeater data
            $isJson = in_array($key, $this->jsonKeys);
            $saveValue = $isJson ? json_encode($value) : $value;
            $type = $isJson ? 'json' : 'string';

            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $saveValue, 'type' => $type]
            );
        }

        // Clear settings cache
        Cache::flush();

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }

    protected function compressSettingsImages(array $data): void
    {
        $manager = new ImageManager(new Driver());

        // Kompres Site Logo
        if (!empty($data['site_logo'])) {
            $this->compressFile($manager, $data['site_logo']);
        }

        // Kompres Slider Hero
        if (!empty($data['home_hero_slides'])) {
            foreach ($data['home_hero_slides'] as $slide) {
                if (!empty($slide['image'])) {
                    $this->compressFile($manager, $slide['image']);
                }
            }
        }
    }

    protected function compressFile(ImageManager $manager, string $path): void
    {
        $fullPath = Storage::disk('public')->path($path);

        if (!file_exists($fullPath)) return;

        try {
            $image = $manager->read($fullPath);
            
            // Resize jika lebar lebih dari 1920px untuk menghemat ukuran
            if ($image->width() > 1920) {
                $image->scale(width: 1920);
            }

            // Simpan kembali dengan kualitas 80% (JPEG)
            $image->toJpeg(80)->save($fullPath);
        } catch (\Exception $e) {
            // Jika gagal (bukan gambar), abaikan saja
        }
    }
}
