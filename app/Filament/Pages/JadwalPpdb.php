<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Models\PpdbSchedule;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section as FormSection;
use Filament\Support\Enums\MaxWidth;

class JadwalPpdb extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Jadwal SPMB';
    protected static ?string $title = 'Jadwal Pelaksanaan SPMB';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'jadwal-spmb';

    protected static string $view = 'filament.pages.jadwal-ppdb';

    public ?PpdbSchedule $schedule = null;
    public ?AcademicYear $activeYear = null;

    public function mount(): void
    {
        $this->activeYear = AcademicYear::where('is_aktif', true)->first();
        if ($this->activeYear) {
            $this->schedule = PpdbSchedule::where('academic_year_id', $this->activeYear->id)
                ->whereNull('school_info_id')
                ->first();
        }
    }

    protected function getHeaderActions(): array
    {
        if (!$this->activeYear || !auth()->user()->hasRole('superadmin')) {
            return [];
        }

        if ($this->schedule) {
            return [
                Action::make('edit')
                    ->label('Edit Jadwal')
                    ->icon('heroicon-m-pencil-square')
                    ->modalWidth(MaxWidth::TwoExtraLarge)
                    ->slideOver()
                    ->fillForm($this->schedule->toArray())
                    ->form($this->getScheduleFormSchema())
                    ->action(function (array $data) {
                        $this->schedule->update($data);
                        $this->schedule->refresh();
                        \Filament\Notifications\Notification::make()
                            ->title('Jadwal berhasil diperbarui')
                            ->success()
                            ->send();
                    })
            ];
        }

        return [
            Action::make('create')
                ->label('Buat Jadwal Baru')
                ->icon('heroicon-m-plus')
                ->modalWidth(MaxWidth::TwoExtraLarge)
                ->slideOver()
                ->form($this->getScheduleFormSchema())
                ->action(function (array $data) {
                    $data['academic_year_id'] = $this->activeYear->id;
                    $data['school_info_id'] = null; // Always Global
                    $this->schedule = PpdbSchedule::create($data);
                    \Filament\Notifications\Notification::make()
                        ->title('Jadwal berhasil dibuat')
                        ->success()
                        ->send();
                })
        ];
    }

    protected function getScheduleFormSchema(): array
    {
        return [
            FormSection::make('Timeline Pelaksanaan')
                ->description('Atur tanggal pelaksanaan untuk setiap tahap SPMB.')
                ->schema([
                    Fieldset::make('Pendaftaran (4 Hari)')
                        ->schema([
                            DatePicker::make('tgl_pendaftaran_1')->label('Hari Ke-1')->required(),
                            DatePicker::make('tgl_pendaftaran_2')->label('Hari Ke-2')->required(),
                            DatePicker::make('tgl_pendaftaran_3')->label('Hari Ke-3')->required(),
                            DatePicker::make('tgl_pendaftaran_4')->label('Hari Ke-4')->required(),
                        ])->columns(4),
                    Fieldset::make('Ukur Jarak (2 Hari)')
                        ->schema([
                            DatePicker::make('tgl_ukur_jarak_1')->label('Hari Ke-1'),
                            DatePicker::make('tgl_ukur_jarak_2')->label('Hari Ke-2'),
                        ])->columns(2),
                    Fieldset::make('Analisis dan Pengesahan')
                        ->schema([
                            DatePicker::make('tgl_analisis_mulai')->label('Mulai'),
                            DatePicker::make('tgl_analisis_selesai')->label('Selesai'),
                        ]),
                    Fieldset::make('Pengumuman Hasil')
                        ->schema([
                            DatePicker::make('tgl_pengumuman')->label('Tanggal Pengumuman')->columnSpanFull(),
                        ]),
                    Fieldset::make('Daftar Ulang (2 Hari)')
                        ->schema([
                            DatePicker::make('tgl_daftar_ulang_1')->label('Hari Ke-1'),
                            DatePicker::make('tgl_daftar_ulang_2')->label('Hari Ke-2'),
                        ])->columns(2),
                    Fieldset::make('Awal Tahun Pelajaran')
                        ->schema([
                            DatePicker::make('tgl_awal_tahun')->label('Tanggal Awal Tahun')->columnSpanFull(),
                        ]),
                ]),
            FormSection::make('Pengaturan Tambahan')
                ->schema([
                    Toggle::make('is_aktif')
                        ->label('Status Aktif')
                        ->default(true),
                    Textarea::make('keterangan')
                        ->label('Keterangan / Catatan')
                        ->rows(2),
                ])
        ];
    }
}
