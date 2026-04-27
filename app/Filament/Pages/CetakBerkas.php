<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Models\Student;
use App\Models\SchoolInfo;
use App\Models\AdmissionPath;
use Filament\Notifications\Notification;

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
        return Action::make('cetakPendaftaran')
            ->label('Cetak Bukti Daftar')
            ->icon('heroicon-o-user-circle')
            ->color('info')
            ->size('lg')
            ->modalHeading('Cetak Bukti Pendaftaran Siswa')
            ->modalDescription('Cari siswa menggunakan NISN, No Pendaftaran, atau Nama Lengkap. Setelah peserta ditemukan, klik tombol print untuk membuka bukti daftar.')
            ->modalSubmitActionLabel('Print Bukti Daftar')
            ->form([
                \Filament\Forms\Components\Select::make('student_id')
                    ->label('Cari Peserta (Ketik NISN, No Pendaftaran, atau Nama)')
                    ->searchable()
                    ->preload(false)
                    ->placeholder('Ketik untuk mencari peserta...')
                    ->getSearchResultsUsing(function (string $search) {
                        $user = auth()->user();
                        $query = Student::query()
                            ->where('status_seleksi', '!=', 'withdrawn')
                            ->where(function($q) use ($search) {
                                $q->where('nisn', 'like', "%{$search}%")
                                  ->orWhere('no_pendaftaran', 'like', "%{$search}%")
                                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
                            });

                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        }

                        return $query->limit(50)->get()->mapWithKeys(function ($student) {
                            return [$student->id => "{$student->nama_lengkap} (NISN: {$student->nisn} | No: {$student->no_pendaftaran})"];
                        });
                    })
                    ->getOptionLabelUsing(function ($value): ?string {
                        $student = Student::find($value);

                        return $student
                            ? "{$student->nama_lengkap} (NISN: {$student->nisn} | No: {$student->no_pendaftaran})"
                            : null;
                    })
                    ->required(),
            ])
            ->action(function (array $data) {
                $student = Student::query()
                    ->when(
                        auth()->user()?->school_info_id !== null,
                        fn ($query) => $query->where('school_info_id', auth()->user()->school_info_id)
                    )
                    ->where('status_seleksi', '!=', 'withdrawn')
                    ->find($data['student_id']);

                if (! $student) {
                    Notification::make()
                        ->title('Data siswa tidak ditemukan')
                        ->danger()
                        ->send();

                    return null;
                }

                return redirect()->route('admin.students.print', $student);
            });
    }

    // 2. Action Cetak Laporan Harian
    public function cetakLaporanHarianAction(): Action
    {
        return Action::make('cetakLaporanHarian')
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
        return Action::make('cetakRekapitulasi')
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
        return Action::make('cetakPengumuman')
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
