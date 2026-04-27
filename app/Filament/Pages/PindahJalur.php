<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Student;
use App\Models\AdmissionPath;

class PindahJalur extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon  = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Pindah Jalur';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int    $navigationSort  = 4;
    protected static ?string $title           = 'Pindah Jalur Pendaftaran';

    protected static string $view = 'filament.pages.pindah-jalur';

    public function boot(): void
    {
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            'tables::toolbar.search.before',
            fn () => view('filament.pages.live-ranking-filter'),
            scopes: static::class,
        );
    }

    public function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->query(
                Student::query()
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
                    ->when($user->school_info_id !== null, fn (Builder $q) => $q->where('school_info_id', $user->school_info_id))
            )
            ->columns([
                TextColumn::make('no_pendaftaran')
                    ->label('No. Daftar')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('admissionPath.nama')
                    ->label('Jalur Saat Ini')
                    ->badge()
                    ->color('secondary'),
                TextColumn::make('status_seleksi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft'    => 'gray',
                        'verified' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'reserve'  => 'info',
                    }),
                TextColumn::make('tanggal_mendaftar')
                    ->label('Tgl Daftar')
                    ->date()
                    ->sortable(),
            ])
            ->actions([
                \Filament\Tables\Actions\Action::make('pindah_jalur')
                    ->label('Pindah Jalur')
                    ->icon('heroicon-o-arrows-right-left')
                    ->color('warning')
                    ->form(function (Student $record): array {
                        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

                        $targetOptions = \App\Models\AdmissionPath::where('status', true)
                            ->where('id', '!=', $record->admission_path_id)
                            ->where('school_info_id', $record->school_info_id)
                            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
                            ->pluck('nama', 'id')
                            ->toArray();

                        $infoHtml =
                            '<div class="rounded border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-700 space-y-0.5">'
                            . '<div class="flex gap-2"><span class="text-gray-400 w-20 shrink-0">Nama</span><span class="font-medium">' . e($record->nama_lengkap) . '</span></div>'
                            . '<div class="flex gap-2"><span class="text-gray-400 w-20 shrink-0">NISN</span><span class="font-medium">' . e($record->nisn) . '</span></div>'
                            . '<div class="flex gap-2"><span class="text-gray-400 w-20 shrink-0">Jalur Saat Ini</span><span class="font-medium">' . e($record->admissionPath?->nama ?? '-') . '</span></div>'
                            . '<div class="flex gap-2"><span class="text-gray-400 w-20 shrink-0">Status</span><span class="font-medium">' . e($record->status_seleksi) . '</span></div>'
                            . '</div>';

                        return [
                            \Filament\Forms\Components\Wizard::make([
                                \Filament\Forms\Components\Wizard\Step::make('Konfirmasi')
                                    ->icon('heroicon-m-information-circle')
                                    ->schema([
                                        \Filament\Forms\Components\Placeholder::make('info_siswa')
                                            ->label('')
                                            ->content(new \Illuminate\Support\HtmlString($infoHtml)),
                                        \Filament\Forms\Components\Checkbox::make('konfirmasi')
                                            ->label('Yakin ingin pindah jalur?')
                                            ->required()
                                            ->accepted()
                                            ->validationMessages([
                                                'accepted' => 'Centang untuk melanjutkan.',
                                            ]),
                                    ]),
                                \Filament\Forms\Components\Wizard\Step::make('Pilih Jalur')
                                    ->icon('heroicon-m-arrows-right-left')
                                    ->schema([
                                        \Filament\Forms\Components\Select::make('jalur_tujuan_id')
                                            ->label('Jalur Tujuan')
                                            ->options($targetOptions)
                                            ->required()
                                            ->searchable()
                                            ->placeholder('-- Pilih jalur --'),
                                        \Filament\Forms\Components\Textarea::make('alasan')
                                            ->label('Alasan Pindah Jalur')
                                            ->required()
                                            ->placeholder('Jelaskan alasan memindahkan jalur siswa ini...'),
                                        \Filament\Forms\Components\Checkbox::make('persetujuan_anak')
                                            ->label('Saya menyatakan bahwa pindah jalur ini dilakukan atas persetujuan calon peserta didik (anak)')
                                            ->required()
                                            ->accepted()
                                            ->validationMessages([
                                                'accepted' => 'Persetujuan anak wajib dicentang.',
                                            ]),
                                    ]),
                            ])->columnSpanFull(),
                        ];
                    })
                    ->action(function (Student $record, array $data): void {
                        $jalurLamaId = $record->admission_path_id;
                        $jalurBaru = \App\Models\AdmissionPath::find($data['jalur_tujuan_id']);
                        $jalurLamaNama = $record->admissionPath?->nama ?? '-';
                        
                        $catatanBaru = "Pindah jalur dari {$jalurLamaNama} ke " . ($jalurBaru?->nama ?? '-') . " pada " . now()->format('d/m/Y H:i') . ".\nAlasan: " . $data['alasan'];
                        $catatanVerifikasi = $record->catatan_verifikasi ? $record->catatan_verifikasi . "\n\n" . $catatanBaru : $catatanBaru;

                        $record->update([
                            'admission_path_id' => $data['jalur_tujuan_id'],
                            'catatan_verifikasi' => $catatanVerifikasi,
                        ]);

                        \App\Models\PathChangeHistory::create([
                            'student_id' => $record->id,
                            'old_path_id' => $jalurLamaId,
                            'new_path_id' => $data['jalur_tujuan_id'],
                            'changed_by_user_id' => auth()->id(),
                            'alasan' => $data['alasan'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Jalur berhasil diubah')
                            ->body($record->nama_lengkap . ' → ' . ($jalurBaru?->nama ?? '-'))
                            ->success()
                            ->send();
                    })
                    ->modalHeading(fn (Student $record) => 'Pindah Jalur: ' . $record->nama_lengkap)
                    ->modalSubmitActionLabel('Pindah Jalur')
                    ->modalWidth('md'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('school_info_id')
                    ->options(fn () => \App\Models\SchoolInfo::orderBy('nama_sekolah')->pluck('nama_sekolah', 'id')->toArray())
                    ->query(function (Builder $query, array $data) {
                        $user = auth()->user();
                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        } elseif (!empty($data['value'])) {
                            $query->where('school_info_id', $data['value']);
                        }
                    }),
                \Filament\Tables\Filters\SelectFilter::make('admission_path_id')
                    ->options(function () {
                        $user = auth()->user();
                        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
                        $query = \App\Models\AdmissionPath::where('status', true);

                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        }

                        if ($activeYear) {
                            $query->where('academic_year_id', $activeYear->id);
                        }

                        return $query->pluck('nama', 'id')->toArray();
                    })
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['value'])) {
                            $query->where('admission_path_id', $data['value']);
                        }
                    })
            ])
            ->filtersTriggerAction(
                fn (\Filament\Tables\Actions\Action $action) => $action->hidden(),
            );
    }

    protected function getFooterWidgets(): array
    {
        return [
            \App\Filament\Widgets\PathChangeHistoryWidget::class,
        ];
    }
}
