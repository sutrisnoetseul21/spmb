<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Student;
use Filament\Actions\Action;

class PencabutanBerkas extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon  = 'heroicon-o-document-minus';
    protected static ?string $navigationLabel = 'Pencabutan Berkas';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int    $navigationSort  = 5;
    protected static ?string $title           = 'Pencabutan Berkas Pendaftaran';

    protected static string $view = 'filament.pages.pencabutan-berkas';

    public function cabutBerkasAction(): Action
    {
        return Action::make('cabutBerkas')
            ->label('Cabut Berkas Siswa')
            ->icon('heroicon-o-minus-circle')
            ->color('danger')
            ->size('lg')
            ->modalHeading('Pencabutan Berkas Pendaftaran')
            ->modalDescription('Cari siswa menggunakan NISN atau No Pendaftaran untuk melakukan pencabutan berkas.')
            ->form([
                \Filament\Forms\Components\Select::make('student_id')
                    ->label('Cari Siswa (Ketik NISN atau No Pendaftaran)')
                    ->searchable()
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
                        return $student ? "{$student->nama_lengkap} (NISN: {$student->nisn} | No: {$student->no_pendaftaran})" : null;
                    })
                    ->required(),
                \Filament\Forms\Components\Textarea::make('alasan')
                    ->label('Alasan Pencabutan Berkas')
                    ->required()
                    ->placeholder('Tuliskan alasan lengkap...'),
                \Filament\Forms\Components\Checkbox::make('konfirmasi')
                    ->label('Saya menyatakan bahwa pencabutan berkas ini telah disetujui oleh siswa dan/atau orang tua')
                    ->accepted()
                    ->required()
                    ->validationMessages([
                        'accepted' => 'Persetujuan wajib dicentang.',
                    ]),
            ])
            ->action(function (array $data) {
                $student = Student::find($data['student_id']);
                if (!$student) return;

                $catatanBaru = "Pencabutan berkas pada " . now()->format('d/m/Y H:i') . ".\nAlasan: " . $data['alasan'];
                $catatanVerifikasi = $student->catatan_verifikasi ? $student->catatan_verifikasi . "\n\n" . $catatanBaru : $catatanBaru;

                $student->update([
                    'status_seleksi' => 'withdrawn',
                    'alasan_cabut_berkas' => $data['alasan'],
                    'catatan_verifikasi' => $catatanVerifikasi,
                ]);

                \Filament\Notifications\Notification::make()
                    ->title('Berkas berhasil dicabut')
                    ->success()
                    ->send();
            });
    }

    public function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->query(
                Student::query()
                    ->where('status_seleksi', 'withdrawn')
                    ->when($user->school_info_id !== null, fn (Builder $q) => $q->where('school_info_id', $user->school_info_id))
            )
            ->columns([
                TextColumn::make('no_pendaftaran')
                    ->label('No. Daftar')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('admissionPath.nama')
                    ->label('Jalur Pendaftaran')
                    ->badge()
                    ->color('secondary'),
                TextColumn::make('schoolInfo.nama_sekolah')
                    ->label('Sekolah Tujuan')
                    ->visible(fn () => auth()->user()->school_info_id === null),
                TextColumn::make('alasan_cabut_berkas')
                    ->label('Alasan Cabut Berkas')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('updated_at')
                    ->label('Waktu Dicabut')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                \Filament\Tables\Actions\Action::make('pulihkan_berkas')
                    ->label('Pulihkan Berkas')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Pulihkan Berkas Pendaftaran')
                    ->modalDescription('Apakah Anda yakin ingin memulihkan berkas ini? Status pendaftaran akan dikembalikan menjadi Terverifikasi.')
                    ->modalSubmitActionLabel('Ya, Pulihkan')
                    ->action(function (Student $record) {
                        $catatanBaru = "Pencabutan berkas dibatalkan (dipulihkan) pada " . now()->format('d/m/Y H:i') . " oleh " . auth()->user()->name . ".";
                        $catatanVerifikasi = $record->catatan_verifikasi ? $record->catatan_verifikasi . "\n\n" . $catatanBaru : $catatanBaru;

                        $record->update([
                            'status_seleksi' => 'verified',
                            'alasan_cabut_berkas' => null,
                            'catatan_verifikasi' => $catatanVerifikasi,
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Berkas berhasil dipulihkan')
                            ->success()
                            ->send();
                    })
            ])
            ->defaultSort('updated_at', 'desc');
    }
}
