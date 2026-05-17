<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Models\Student;
use App\Models\SchoolInfo;
use App\Models\AdmissionPath;
use Filament\Notifications\Notification;
use Carbon\Carbon;

class CetakBerkas extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationLabel = 'Cetak Berkas';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 3;
    protected static ?string $title = 'Cetak Berkas Pendaftaran';

    protected static string $view = 'filament.pages.cetak-berkas';

    protected function getAvailableReportDateOptions(?string $schoolId = null): array
    {
        return Student::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->selectRaw('DATE(created_at) as report_date')
            ->distinct()
            ->orderByDesc('report_date')
            ->pluck('report_date')
            ->mapWithKeys(fn ($date) => [
                $date => Carbon::parse($date)->format('d M Y'),
            ])
            ->all();
    }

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
                                $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
                                $q->where('nisn', $likeOperator, "%{$search}%")
                                  ->orWhere('no_pendaftaran', $likeOperator, "%{$search}%")
                                  ->orWhere('nama_lengkap', $likeOperator, "%{$search}%");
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
            ->modalDescription('Pilih tanggal laporan. Jika login sebagai superadmin, pilih juga sekolah tujuan untuk dicetak.')
            ->modalSubmitActionLabel('Print Laporan Harian')
            ->form([
                \Filament\Forms\Components\Select::make('tanggal')
                    ->label('Pilih Tanggal')
                    ->options(function (\Filament\Forms\Get $get): array {
                        $schoolId = auth()->user()?->school_info_id ?? $get('school_info_id');

                        return $this->getAvailableReportDateOptions(
                            filled($schoolId) ? (string) $schoolId : null,
                        );
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->default(function (): ?string {
                        $schoolId = auth()->user()?->school_info_id;

                        return array_key_first($this->getAvailableReportDateOptions(
                            filled($schoolId) ? (string) $schoolId : null,
                        ));
                    })
                    ->required(),
                \Filament\Forms\Components\Select::make('school_info_id')
                    ->label('Sekolah Tujuan')
                    ->options(fn () => SchoolInfo::orderBy('nama_sekolah')->pluck('nama_sekolah', 'id'))
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (\Filament\Forms\Set $set, $state): void {
                        $set(
                            'tanggal',
                            array_key_first($this->getAvailableReportDateOptions(
                                filled($state) ? (string) $state : null,
                            )),
                        );
                    })
                    ->visible(fn () => auth()->user()?->school_info_id === null)
                    ->required(fn () => auth()->user()?->school_info_id === null),
            ])
            ->action(function (array $data) {
                $schoolId = auth()->user()?->school_info_id ?? ($data['school_info_id'] ?? null);

                if ((auth()->user()?->school_info_id === null) && blank($schoolId)) {
                    Notification::make()
                        ->title('Sekolah tujuan wajib dipilih')
                        ->danger()
                        ->send();

                    return null;
                }

                return redirect()->route('admin.daily-report.print', [
                    'tanggal' => $data['tanggal'],
                    'school_info_id' => $schoolId,
                ]);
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
            ->modalDescription('Cetak rekapitulasi total seluruh pendaftaran. Jika login sebagai superadmin, pilih sekolah tujuan untuk dicetak.')
            ->modalSubmitActionLabel('Print Rekap Total')
            ->form([
                \Filament\Forms\Components\Select::make('school_info_id')
                    ->label('Sekolah Tujuan')
                    ->options(fn () => SchoolInfo::orderBy('nama_sekolah')->pluck('nama_sekolah', 'id'))
                    ->searchable()
                    ->visible(fn () => auth()->user()?->school_info_id === null)
                    ->required(fn () => auth()->user()?->school_info_id === null),
            ])
            ->action(function (array $data) {
                $schoolId = auth()->user()?->school_info_id ?? ($data['school_info_id'] ?? null);

                if ((auth()->user()?->school_info_id === null) && blank($schoolId)) {
                    Notification::make()
                        ->title('Sekolah tujuan wajib dipilih')
                        ->danger()
                        ->send();

                    return null;
                }

                return redirect()->route('admin.summary-report.print', [
                    'school_info_id' => $schoolId,
                ]);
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
            ->modalDescription('Cetak daftar hasil seleksi semua jalur berdasarkan ranking dan kuota.')
            ->modalSubmitActionLabel('Print Pengumuman')
            ->form([
                \Filament\Forms\Components\Select::make('school_info_id')
                    ->label('Sekolah Tujuan')
                    ->options(fn () => SchoolInfo::orderBy('nama_sekolah')->pluck('nama_sekolah', 'id'))
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (\Filament\Forms\Set $set): void {
                        $set('admission_path_id', null);
                    })
                    ->visible(fn () => auth()->user()?->school_info_id === null)
                    ->required(fn () => auth()->user()?->school_info_id === null),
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
                $schoolId = auth()->user()?->school_info_id ?? ($data['school_info_id'] ?? null);

                if ((auth()->user()?->school_info_id === null) && blank($schoolId)) {
                    Notification::make()
                        ->title('Sekolah tujuan wajib dipilih')
                        ->danger()
                        ->send();

                    return null;
                }

                return redirect()->route('admin.announcement.print', [
                    'school_info_id' => $schoolId,
                    'status' => $data['status'],
                ]);
            });
    }
}
