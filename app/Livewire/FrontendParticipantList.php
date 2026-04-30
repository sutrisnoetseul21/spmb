<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class FrontendParticipantList extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Student::query()
                    ->where('school_info_id', auth()->user()->school_info_id)
                    ->whereHas('academicYear', fn ($q) => $q->where('is_aktif', true))
            )
            ->columns([
                TextColumn::make('no_pendaftaran')
                    ->label('No. Daftar')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                    
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Student $record): string => $record->nisn ?? '-'),
                    
                TextColumn::make('schoolOfOrigin.nama')
                    ->label('Asal Sekolah')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        return $state;
                    }),
                    
                TextColumn::make('admissionPath.nama')
                    ->label('Jalur Masuk')
                    ->sortable()
                    ->badge()
                    ->color('info'),
                    
                TextColumn::make('status_seleksi')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'gray' => 'draft',
                        'warning' => 'verified',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                        'primary' => 'reserve',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'verified' => 'Verifikasi',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                        'reserve' => 'Cadangan',
                        default => $state,
                    })
                    ->sortable(),
                    
                TextColumn::make('created_at')
                    ->label('Tgl Input')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Student $record): string => route('admin.students.print', $record))
                    ->openUrlInNewTab()
                    ->color('gray'),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum Ada Pendaftar')
            ->emptyStateDescription('Daftar peserta didik baru akan muncul di sini setelah diinput.')
            ->emptyStateIcon('heroicon-o-users');
    }

    public function render()
    {
        return view('livewire.frontend-participant-list');
    }
}
