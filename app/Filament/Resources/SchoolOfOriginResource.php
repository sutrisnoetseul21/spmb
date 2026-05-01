<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolOfOriginResource\Pages;
use App\Filament\Resources\SchoolOfOriginResource\RelationManagers;
use App\Models\SchoolOfOrigin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Enums\FiltersLayout;
use App\Models\AcademicYear;

class SchoolOfOriginResource extends Resource
{
    protected static ?string $model = SchoolOfOrigin::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Asal Sekolah SD/MI';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 4;
    protected static ?string $slug = 'asal-sekolah';

    protected static ?string $modelLabel = 'Asal Sekolah SD/MI';
    protected static ?string $pluralModelLabel = 'Asal Sekolah SD/MI';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Sekolah')
                    ->schema([
                        Forms\Components\Select::make('school_info_id')
                            ->label('Sekolah')
                            ->relationship('schoolInfo', 'nama_sekolah')
                            ->default(fn () => auth()->user()->school_info_id)
                            ->required()
                            ->disabled(fn () => auth()->user()->school_info_id !== null)
                            ->dehydrated()
                            ->searchable()
                            ->preload(),
                    ]),
                Forms\Components\Section::make('Data Sekolah Asal (SD/MI)')
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Sekolah Asal')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('npsn')
                            ->label('NPSN Sekolah Asal')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat')
                            ->rows(2),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kecamatan')
                                    ->label('Kecamatan'),
                                Forms\Components\TextInput::make('kabupaten_kota')
                                    ->label('Kabupaten/Kota'),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Sekolah Asal')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('npsn')
                    ->label('NPSN')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kecamatan')
                    ->label('Kecamatan'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_info_id')
                    ->label('Sekolah')
                    ->relationship('schoolInfo', 'nama_sekolah')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->school_info_id === null),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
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

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Filter per Sekolah (Multi-Tenancy)
        if ($user->hasAnyRole(['admin_sekolah', 'input_peserta']) && $user->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        return $query;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'input_peserta']);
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
            'index' => Pages\ListSchoolOfOrigins::route('/'),
            'create' => Pages\CreateSchoolOfOrigin::route('/create'),
            'edit' => Pages\EditSchoolOfOrigin::route('/{record}/edit'),
        ];
    }
}
