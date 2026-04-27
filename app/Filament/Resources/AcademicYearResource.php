<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicYearResource\Pages;
use App\Filament\Resources\AcademicYearResource\RelationManagers;
use App\Models\AcademicYear;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcademicYearResource extends Resource
{
    protected static ?string $model = AcademicYear::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Tahun Pelajaran';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'tahun-pelajaran';

    protected static ?string $modelLabel = 'Tahun Pelajaran';
    protected static ?string $pluralModelLabel = 'Tahun Pelajaran';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Tahun Pelajaran')
                            ->placeholder('Contoh: 2025/2026')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('tahun_mulai')
                                    ->label('Tahun Mulai')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\TextInput::make('tahun_selesai')
                                    ->label('Tahun Selesai')
                                    ->numeric()
                                    ->required(),
                            ]),
                        Forms\Components\Toggle::make('is_aktif')
                            ->label('Status Aktif')
                            ->helperText('Hanya satu tahun pelajaran yang boleh aktif dalam satu waktu.')
                            ->default(false),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Tahun Pelajaran')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun_mulai')
                    ->label('Mulai')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun_selesai')
                    ->label('Selesai')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_aktif')
                    ->label('Status')
                    ->boolean()
                    ->sortable(),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAcademicYears::route('/'),
            'create' => Pages\CreateAcademicYear::route('/create'),
            'edit' => Pages\EditAcademicYear::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('superadmin');
    }
}
