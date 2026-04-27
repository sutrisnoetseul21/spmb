<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DistanceRangeResource\Pages;
use App\Filament\Resources\DistanceRangeResource\RelationManagers;
use App\Models\DistanceRange;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DistanceRangeResource extends Resource
{
    protected static ?string $model = DistanceRange::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationLabel = 'Range Jarak';
    protected static ?string $navigationGroup = 'Pengaturan PPDB';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Range (Misal: 0 - 1000m)'),
                Forms\Components\TextInput::make('min_distance')
                    ->numeric()
                    ->nullable()
                    ->label('Minimal Jarak (Meter)')
                    ->helperText('Kosongkan jika tidak ada batas minimal.'),
                Forms\Components\TextInput::make('max_distance')
                    ->numeric()
                    ->nullable()
                    ->label('Maksimal Jarak (Meter)')
                    ->helperText('Kosongkan jika tidak ada batas maksimal.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Range'),
                Tables\Columns\TextColumn::make('min_distance')
                    ->numeric()
                    ->sortable()
                    ->label('Minimal (m)'),
                Tables\Columns\TextColumn::make('max_distance')
                    ->numeric()
                    ->sortable()
                    ->label('Maksimal (m)'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDistanceRanges::route('/'),
        ];
    }
}
