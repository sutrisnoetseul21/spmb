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
use Filament\Resources\Components\Tab;

class LiveRanking extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Live Ranking';
    protected static ?string $title = 'Live Ranking PPDB';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.live-ranking';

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
        $getSortedIds = function (?int $pathId) {
            if (!$pathId) return [];
            static $cache = [];
            if (isset($cache[$pathId])) {
                return $cache[$pathId];
            }
            
            $path = \App\Models\AdmissionPath::find($pathId);
            if (!$path) {
                $cache[$pathId] = [];
                return [];
            }
            
            $query = \App\Models\Student::where('admission_path_id', $pathId)
                                        ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);
            
            if ($path->dasar_seleksi === 'nilai') {
                 $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                       ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                       ->orderBy('students.created_at', 'ASC')
                       ->select('students.id');
            } else {
                 $query->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC')
                       ->orderBy('students.created_at', 'ASC')
                       ->select('students.id');
            }
            
            $cache[$pathId] = $query->pluck('id')->toArray();
            return $cache[$pathId];
        };

        $user = auth()->user();

        return $table
            ->query(
                Student::query()
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
                    ->when($user->school_info_id !== null, fn (Builder $q) => $q->where('school_info_id', $user->school_info_id))
            )
            ->columns([
                TextColumn::make('ranking')
                    ->label('Ranking')
                    ->state(function (Student $record) use ($getSortedIds) {
                        $allIds = $getSortedIds($record->admission_path_id);
                        $rank = array_search($record->id, $allIds);
                        if ($rank === false) return '-';
                        $path = $record->admissionPath;
                        $rankNum = $rank + 1;
                        return "{$rankNum} / " . ($path->kuota ?? 0);
                    })
                    ->badge()
                    ->color('info'),
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('admissionPath.nama')
                    ->label('Jalur Masuk')
                    ->badge()
                    ->color('secondary')
                    ->sortable()
                    ->visible(function () {
                        $filterState = $this->tableFilters['admission_path_id']['value'] ?? null;
                        return empty($filterState);
                    }),
                TextColumn::make('skor_akhir')
                    ->label('Total Nilai')
                    ->state(function (Student $record) {
                        $grade = \App\Models\StudentGrade::where('student_id', $record->id)->first();
                        return $grade?->skor_akhir ?? 'N/A';
                    })
                    ->badge()
                    ->color('info')
                    ->sortable(query: function (Builder $query, string $direction) {
                        $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                              ->orderBy('student_grades.skor_akhir', $direction)
                              ->select('students.*');
                    })
                    ->visible(function () {
                        $filterState = $this->tableFilters['admission_path_id']['value'] ?? null;
                        if (empty($filterState)) return true;
                        $path = \App\Models\AdmissionPath::find($filterState);
                        return $path?->dasar_seleksi === 'nilai';
                    }),
                TextColumn::make('jarak_sekolah_meter')
                    ->label('Jarak ke Sekolah')
                    ->state(function (Student $record) {
                        return $record->jarak_sekolah_meter ? $record->jarak_sekolah_meter . ' Meter' : 'N/A';
                    })
                    ->badge()
                    ->color('warning')
                    ->sortable()
                    ->visible(function () {
                        $filterState = $this->tableFilters['admission_path_id']['value'] ?? null;
                        if (empty($filterState)) return true;
                        $path = \App\Models\AdmissionPath::find($filterState);
                        return $path?->dasar_seleksi === 'jarak';
                    }),
                TextColumn::make('status_lolos')
                    ->label('Indikator Kuota')
                    ->state(function (Student $record) use ($getSortedIds) {
                        $allIds = $getSortedIds($record->admission_path_id);
                        $rank = array_search($record->id, $allIds);
                        $path = $record->admissionPath;
                        if ($rank === false || !$path) return 'N/A';
                        return ($rank + 1) <= $path->kuota ? 'Aman' : 'Tergeser';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aman' => 'success',
                        'Tergeser' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([])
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
                            $path = \App\Models\AdmissionPath::find($data['value']);
                            if ($path && $path->dasar_seleksi === 'nilai') {
                                $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                                      ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                                      ->select('students.*');
                            } else {
                                $query->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC');
                            }
                        }
                    })
            ])
            ->filtersTriggerAction(
                fn (\Filament\Tables\Actions\Action $action) => $action->hidden(),
            );
    }
}
