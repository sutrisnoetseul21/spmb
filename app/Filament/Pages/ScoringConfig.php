<?php

namespace App\Filament\Pages;

use App\Models\AppSetting;
use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class ScoringConfig extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Perhitungan Nilai Prestasi';
    protected static ?string $navigationGroup = 'Pengaturan PPDB';
    protected static ?int $navigationSort = 4;
    protected static ?string $slug = 'perhitungan-nilai-prestasi';
    protected static ?string $title = 'Pengaturan Perhitungan Nilai Prestasi';

    protected static string $view = 'filament.pages.scoring-config';

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = [
            'bobot_rapot' => AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25,
            'bobot_tka' => AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75,
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Bobot Penilaian')
                    ->description('Tentukan bobot persentase untuk masing-masing kriteria. Total harus 100%.')
                    ->schema([
                        TextInput::make('bobot_rapot')
                            ->label('Bobot Nilai Rapot (%)')
                            ->numeric()
                            ->suffix('%')
                            ->required()
                            ->live()
                            ->minValue(0)
                            ->maxValue(100),
                        TextInput::make('bobot_tka')
                            ->label('Bobot Nilai TKA (%)')
                            ->numeric()
                            ->suffix('%')
                            ->required()
                            ->live()
                            ->minValue(0)
                            ->maxValue(100),
                        Placeholder::make('total_bobot')
                            ->label('Total Bobot')
                            ->content(function ($get) {
                                $total = (int)($get('bobot_rapot') ?? 0) + (int)($get('bobot_tka') ?? 0);
                                $color = $total === 100 ? 'text-success-600' : 'text-danger-600';
                                return new \Illuminate\Support\HtmlString("<span class='font-bold {$color}'>{$total}%</span>" . ($total !== 100 ? " (Harus 100%)" : ""));
                            }),
                    ])->columns(2),
            ])->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->action('saveSettings')
                ->color('primary'),
        ];
    }

    public function saveSettings(): void
    {
        $this->validate([
            'data.bobot_rapot' => 'required|numeric|min:0|max:100',
            'data.bobot_tka' => 'required|numeric|min:0|max:100',
        ]);

        $total = (int)$this->data['bobot_rapot'] + (int)$this->data['bobot_tka'];

        if ($total !== 100) {
            Notification::make()
                ->title('Total bobot harus 100%')
                ->danger()
                ->send();
            return;
        }

        AppSetting::updateOrCreate(['key' => 'bobot_rapot'], ['value' => $this->data['bobot_rapot'], 'type' => 'number']);
        AppSetting::updateOrCreate(['key' => 'bobot_tka'], ['value' => $this->data['bobot_tka'], 'type' => 'number']);

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }
}
