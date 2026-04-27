<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScoreRangeResource\Pages;
use App\Filament\Resources\ScoreRangeResource\RelationManagers;
use App\Models\ScoreRange;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ScoreRangeResource extends Resource
{
    protected static ?string $model = ScoreRange::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    protected static ?string $navigationLabel = 'Range Nilai';
    protected static ?string $navigationGroup = 'Pengaturan PPDB';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Range (Misal: 80 - 100)'),
                Forms\Components\TextInput::make('min_score')
                    ->numeric()
                    ->nullable()
                    ->label('Minimal Nilai')
                    ->helperText('Kosongkan jika tidak ada batas minimal.'),
                Forms\Components\TextInput::make('max_score')
                    ->numeric()
                    ->nullable()
                    ->label('Maksimal Nilai')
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
                Tables\Columns\TextColumn::make('min_score')
                    ->numeric()
                    ->sortable()
                    ->label('Minimal Nilai'),
                Tables\Columns\TextColumn::make('max_score')
                    ->numeric()
                    ->sortable()
                    ->label('Maksimal Nilai'),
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
            'index' => Pages\ManageScoreRanges::route('/'),
        ];
    }
}
