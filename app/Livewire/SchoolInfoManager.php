<?php

namespace App\Livewire;

use App\Models\SchoolInfo;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms;
use Livewire\Component;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;

class SchoolInfoManager extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public ?SchoolInfo $school = null;
    public bool $isEditing = false;

    public function mount(): void
    {
        // Get the current school from the app context (multi-domain aware)
        $this->school = app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first();

        if ($this->school) {
            $this->form->fill($this->school->toArray());
        }
    }

    public function toggleEdit(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            return;
        }
        $this->isEditing = !$this->isEditing;
    }

    public function form(Form $form): Form
    {
        $hasPermission = auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']);
        $canEdit = $hasPermission && $this->isEditing;

        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Utama')
                    ->description('Informasi dasar pengenal sekolah.')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nama_sekolah')
                                    ->label('Nama Sekolah')
                                    ->disabled()
                                    ->dehydrated(false),
                                Forms\Components\TextInput::make('npsn')
                                    ->label('NPSN')
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('akreditasi')
                                    ->label('Akreditasi')
                                    ->placeholder('Contoh: A (Unggul)')
                                    ->disabled(!$canEdit),
                                Forms\Components\TextInput::make('kepala_sekolah')
                                    ->label('Kepala Sekolah')
                                    ->placeholder('Nama Lengkap beserta Gelar')
                                    ->disabled(!$canEdit),
                                Forms\Components\FileUpload::make('logo')
                                    ->label('Logo Sekolah')
                                    ->image()
                                    ->directory('school-logos')
                                    ->disabled(!$canEdit),
                            ]),
                    ]),

                Forms\Components\Section::make('Kontak & Alamat')
                    ->description('Informasi untuk komunikasi dengan calon pendaftar.')
                    ->schema([
                        Forms\Components\TextInput::make('alamat')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->columnSpanFull()
                            ->disabled(!$canEdit),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('telepon')
                                    ->label('No. WhatsApp / Telepon')
                                    ->tel()
                                    ->required()
                                    ->disabled(!$canEdit),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email Resmi')
                                    ->email()
                                    ->required()
                                    ->disabled(!$canEdit),
                                Forms\Components\TextInput::make('website')
                                    ->label('Situs Web')
                                    ->url()
                                    ->disabled(!$canEdit),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('kecamatan')
                                    ->label('Kecamatan')
                                    ->disabled(!$canEdit),
                                Forms\Components\TextInput::make('kabupaten_kota')
                                    ->label('Kabupaten/Kota')
                                    ->disabled(!$canEdit),
                                Forms\Components\TextInput::make('kode_pos')
                                    ->label('Kode Pos')
                                    ->disabled(!$canEdit),
                            ]),
                    ]),

                Forms\Components\Section::make('Kapasitas Pendaftaran')
                    ->description('Pengaturan teknis untuk PPDB.')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('daya_tampung')
                                    ->label('Total Daya Tampung')
                                    ->helperText('Jumlah total siswa yang akan diterima tahun ini.')
                                    ->numeric()
                                    ->required()
                                    ->disabled(!$canEdit),
                            ]),
                    ]),
            ])
            ->statePath('data')
            ->model($this->school);
    }

    public function save(): void
    {
        if (!auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            Notification::make()
                ->title('Akses Ditolak')
                ->body('Anda tidak memiliki izin untuk mengubah informasi sekolah.')
                ->danger()
                ->send();
            return;
        }

        try {
            $data = $this->form->getState();
            
            if ($this->school) {
                $this->school->update($data);
                $this->isEditing = false;
                
                Notification::make()
                    ->title('Berhasil Disimpan')
                    ->body('Informasi sekolah telah diperbarui.')
                    ->success()
                    ->send();
            }
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Menyimpan')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function render()
    {
        return view('livewire.school-info-manager');
    }
}
