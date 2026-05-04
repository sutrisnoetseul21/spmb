<?php

namespace App\Filament\Pages;

use App\Models\SchoolInfo;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class InformasiSekolah extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Informasi Sekolah';
    protected static ?string $title = 'Informasi Sekolah';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'informasi-sekolah';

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
        $canEdit = !auth()->user()->hasRole('input_peserta');

        return $form
            ->schema([
                Section::make('Informasi Sekolah')
                    ->description('Data profil sekolah untuk kebutuhan pendaftaran.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('nama_sekolah')
                                    ->label('Nama Sekolah')
                                    ->disabled(),
                                TextInput::make('npsn')
                                    ->label('NPSN')
                                    ->disabled(),
                            ]),
                        Textarea::make('alamat')
                            ->label('Alamat (Jalan/Dusun)')
                            ->required()
                            ->rows(2)
                            ->disabled(!$canEdit),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('kode_pos')
                                    ->label('Kode Pos')
                                    ->disabled(!$canEdit),
                                TextInput::make('telepon')
                                    ->label('No WA')
                                    ->required()
                                    ->disabled(!$canEdit),
                                TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->required()
                                    ->disabled(!$canEdit),
                                TextInput::make('daya_tampung')
                                    ->label('Jumlah Daya Tampung')
                                    ->numeric()
                                    ->required()
                                    ->disabled(!$canEdit),
                            ]),
                    ]),
            ])
            ->statePath('data')
            ->model($this->school);
    }

    protected function getFormActions(): array
    {
        if (auth()->user()->hasRole('input_peserta')) {
            return [];
        }

        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        if (auth()->user()->hasRole('input_peserta')) {
            return;
        }

        try {
            $data = $this->form->getState();
            
            if ($this->school) {
                $this->school->update($data);
            }

            Notification::make()
                ->title('Informasi sekolah berhasil disimpan')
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
        return auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'input_peserta']);
    }

    protected static string $view = 'filament.pages.informasi-sekolah';
}
