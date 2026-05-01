<?php

namespace App\Filament\Pages;

use App\Models\SchoolInfo;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class PengaturanSekolah extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Sekolah';
    protected static ?string $title = 'Pengaturan Sekolah';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'pengaturan-sekolah';

    public ?array $data = [];
    public ?SchoolInfo $school = null;

    public function mount(): void
    {
        $this->school = SchoolInfo::first();
        
        if ($this->school) {
            $this->form->fill($this->school->toArray());
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identitas Sekolah')
                    ->description('Informasi dasar mengenai sekolah.')
                    ->schema([
                        CheckboxList::make('academicYears')
                            ->label('Tahun Pelajaran Aktif')
                            ->relationship('academicYears', 'nama')
                            ->columns(3)
                            ->required()
                            ->helperText('Pilih tahun ajaran di mana sekolah ini akan muncul.'),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('nama_sekolah')
                                    ->label('Nama Sekolah')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('npsn')
                                    ->label('NPSN')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('kepala_sekolah')
                                    ->label('Kepala Sekolah')
                                    ->maxLength(255),
                            ]),
                    ]),
                Section::make('Lokasi & Kontak')
                    ->schema([
                        Textarea::make('alamat')
                            ->label('Alamat (Jalan/Dusun)')
                            ->required()
                            ->rows(2),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kelurahan')->label('Desa/Kelurahan')->required(),
                                TextInput::make('kecamatan')->label('Kecamatan')->required(),
                                TextInput::make('kabupaten_kota')->label('Kabupaten/Kota')->required(),
                                TextInput::make('provinsi')->label('Provinsi')->required(),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('kode_pos')->label('Kode Pos'),
                                TextInput::make('telepon')->label('Telepon/WA'),
                                TextInput::make('email')->label('Email')->email(),
                            ]),
                    ]),
                Section::make('Kapasitas')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('daya_tampung')
                                    ->label('Total Daya Tampung (DT)')
                                    ->numeric()
                                    ->default(0)
                                    ->required()
                                    ->helperText('Total daya tampung seluruh siswa baru.'),
                                Placeholder::make('total_kelas_preview')
                                    ->label('Estimasi Jumlah Kelas')
                                    ->content(fn ($get) => $get('daya_tampung') ? ceil($get('daya_tampung') / 32) . ' Kelas' : '-'),
                            ]),
                    ]),
            ])
            ->statePath('data')
            ->model($this->school);
    }

    protected function getHeaderActions(): array
    {
        return [
            // Action::make('save')
            //     ->label('Simpan Perubahan')
            //     ->action('save'),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            
            if ($this->school) {
                $this->school->update($data);
                // Sync relationships manually if needed, but 'relationship' in form should handle it if statePath is not used for that field.
                // Since we use statePath('data'), we might need to handle sync.
                if (isset($data['academicYears'])) {
                    $this->school->academicYears()->sync($data['academicYears']);
                }
            } else {
                $this->school = SchoolInfo::create($data);
                if (isset($data['academicYears'])) {
                    $this->school->academicYears()->sync($data['academicYears']);
                }
            }

            Notification::make()
                ->title('Pengaturan sekolah berhasil disimpan')
                ->success()
                ->send();
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Terjadi kesalahan')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('superadmin');
    }

    protected static string $view = 'filament.pages.pengaturan-sekolah';
}
