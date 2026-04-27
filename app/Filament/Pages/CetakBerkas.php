<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Models\Student;
use App\Models\SchoolInfo;
use App\Models\AdmissionPath;

class CetakBerkas extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationLabel = 'Cetak Berkas';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 3;
    protected static ?string $title = 'Cetak Berkas Pendaftaran';

    protected static string $view = 'filament.pages.cetak-berkas';

    // 1. Action Cetak Bukti Pendaftaran
    public function cetakPendaftaranAction(): Action
    {
        return Action::make('cetak_pendaftaran')
            ->label('Cetak Bukti Daftar')
            ->icon('heroicon-o-user-circle')
            ->color('info')
            ->modalHeading('Cetak Bukti Pendaftaran Siswa')
            ->modalDescription('Cari siswa yang ingin dicetak bukti pendaftarannya.')
            ->form([
                \Filament\Forms\Components\Select::make('student_id')
                    ->label('Pilih Siswa')
                    ->searchable()
                    ->getSearchResultsUsing(function (string $search) {
                        $user = auth()->user();
                        $query = Student::query()
                            ->where(function($q) use ($search) {
                                $q->where('nisn', 'like', "%{$search}%")
                                  ->orWhere('no_pendaftaran', 'like', "%{$search}%")
                                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
                            });

                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        }

                        return $query->limit(50)->get()->mapWithKeys(function ($student) {
                            return [$student->id => "{$student->nama_lengkap} (NISN: {$student->nisn})"];
                        });
                    })
                    ->getOptionLabelUsing(fn ($value): ?string => Student::find($value)?->nama_lengkap)
                    ->required(),
            ])
            ->action(function (array $data) {
                // Logic cetak PDF akan diimplementasikan nanti
                \Filament\Notifications\Notification::make()
                    ->title('Fitur cetak PDF sedang disiapkan')
                    ->info()
                    ->send();
            });
    }

    // 2. Action Cetak Laporan Harian
    public function cetakLaporanHarianAction(): Action
    {
        return Action::make('cetak_laporan_harian')
            ->label('Cetak Laporan Harian')
            ->icon('heroicon-o-calendar')
            ->color('success')
            ->modalHeading('Cetak Laporan Harian Pendaftaran')
            ->form([
                \Filament\Forms\Components\DatePicker::make('tanggal')
                    ->label('Pilih Tanggal')
                    ->default(now())
                    ->required(),
            ])
            ->action(function (array $data) {
                \Filament\Notifications\Notification::make()
                    ->title('Fitur cetak PDF sedang disiapkan')
                    ->info()
                    ->send();
            });
    }

    // 3. Action Cetak Rekapitulasi
    public function cetakRekapitulasiAction(): Action
    {
        return Action::make('cetak_rekapitulasi')
            ->label('Cetak Rekap Total')
            ->icon('heroicon-o-document-chart-bar')
            ->color('warning')
            ->modalHeading('Cetak Rekapitulasi Pendaftaran')
            ->form([
                \Filament\Forms\Components\Select::make('school_info_id')
                    ->label('Pilih Sekolah')
                    ->options(fn() => SchoolInfo::all()->pluck('nama_sekolah', 'id'))
                    ->default(auth()->user()->school_info_id)
                    ->disabled(auth()->user()->school_info_id !== null)
                    ->required(),
            ])
            ->action(function (array $data) {
                \Filament\Notifications\Notification::make()
                    ->title('Fitur cetak PDF sedang disiapkan')
                    ->info()
                    ->send();
            });
    }

    // 4. Action Cetak Pengumuman
    public function cetakPengumumanAction(): Action
    {
        return Action::make('cetak_pengumuman')
            ->label('Cetak Pengumuman')
            ->icon('heroicon-o-megaphone')
            ->color('danger')
            ->modalHeading('Cetak Pengumuman Hasil Seleksi')
            ->form([
                \Filament\Forms\Components\Select::make('admission_path_id')
                    ->label('Jalur Pendaftaran')
                    ->options(fn() => AdmissionPath::all()->pluck('nama', 'id'))
                    ->required(),
                \Filament\Forms\Components\Select::make('status')
                    ->label('Status Siswa')
                    ->options([
                        'accepted' => 'Diterima',
                        'reserve' => 'Cadangan (Jika ada)',
                    ])
                    ->default('accepted')
                    ->required(),
            ])
            ->action(function (array $data) {
                \Filament\Notifications\Notification::make()
                    ->title('Fitur cetak PDF sedang disiapkan')
                    ->info()
                    ->send();
            });
    }
}
