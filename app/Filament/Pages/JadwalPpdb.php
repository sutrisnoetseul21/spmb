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
    protected static ?string $navigationLabel = 'Jadwal PPDB';
    protected static ?string $title = 'Jadwal Pelaksanaan PPDB';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'jadwal-ppdb';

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
        if (!$this->activeYear) {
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
            FormSection::make('Timeline Pendaftaran')
                ->description('Atur tanggal mulai dan selesai untuk setiap tahap PPDB.')
                ->schema([
                    Fieldset::make('Pendaftaran')
                        ->schema([
                            DatePicker::make('tgl_pendaftaran_mulai')->label('Mulai')->required(),
                            DatePicker::make('tgl_pendaftaran_selesai')->label('Selesai')->required(),
                        ]),
                    Fieldset::make('Analisis dan Pengesahan')
                        ->schema([
                            DatePicker::make('tgl_analisis_mulai')->label('Mulai'),
                            DatePicker::make('tgl_analisis_selesai')->label('Selesai'),
                        ]),
                    Fieldset::make('Pengumuman Hasil')
                        ->schema([
                            DatePicker::make('tgl_pengumuman')->label('Tanggal Pengumuman')->columnSpanFull(),
                        ]),
                    Fieldset::make('Daftar Ulang')
                        ->schema([
                            DatePicker::make('tgl_daftar_ulang_mulai')->label('Mulai'),
                            DatePicker::make('tgl_daftar_ulang_selesai')->label('Selesai'),
                        ]),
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
