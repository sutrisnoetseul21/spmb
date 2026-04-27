<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\PathChangeHistory;
use Illuminate\Database\Eloquent\Builder;

class PathChangeHistoryWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;
    protected static ?string $heading = 'Riwayat Pindah Jalur';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->query(
                PathChangeHistory::query()
                    ->with(['student', 'oldPath', 'newPath', 'user'])
                    ->whereHas('student', function (Builder $query) use ($user) {
                        if ($user->school_info_id !== null) {
                            $query->where('school_info_id', $user->school_info_id);
                        }
                    })
                    ->latest()
            )
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('student.nama_lengkap')
                    ->label('Nama Anak')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('oldPath.nama')
                    ->label('Jalur Lama')
                    ->default('-')
                    ->badge()
                    ->color('secondary'),
                TextColumn::make('newPath.nama')
                    ->label('Jalur Baru')
                    ->badge()
                    ->color('warning'),
                TextColumn::make('alasan')
                    ->label('Alasan')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Oleh (Akun)')
                    ->searchable()
                    ->sortable(),
            ]);
    }
}
