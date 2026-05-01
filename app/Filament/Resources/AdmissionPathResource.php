<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdmissionPathResource\Pages;
use App\Filament\Resources\AdmissionPathResource\RelationManagers;
use App\Models\AdmissionPath;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdmissionPathResource extends Resource
{
    protected static ?string $model = AdmissionPath::class;

    protected static ?string $navigationLabel = 'Jalur Pendaftaran';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'jalur-pendaftaran';

    protected static ?string $pluralLabel = 'Jalur Pendaftaran';
    protected static ?string $modelLabel = 'Jalur SPMB';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('school_info_id')
                                    ->label('Sekolah')
                                    ->relationship('schoolInfo', 'nama_sekolah')
                                    ->default(fn () => auth()->user()->school_info_id)
                                    ->required()
                                    ->disabled(fn () => auth()->user()->school_info_id !== null)
                                    ->dehydrated(),
                                Forms\Components\Select::make('academic_year_id')
                                    ->label('Tahun Pelajaran')
                                    ->relationship('academicYear', 'nama')
                                    ->default(fn () => \App\Models\AcademicYear::where('is_aktif', true)->first()?->id)
                                    ->required(),
                            ]),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Jalur')
                            ->placeholder('Contoh: Jalur Zonasi')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('kuota')
                                    ->label('Daya Tampung')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\TextInput::make('kuota_persen')
                                    ->label('Target (%)')
                                    ->numeric()
                                    ->suffix('%'),
                                Forms\Components\Select::make('dasar_seleksi')
                                    ->label('Dasar Seleksi')
                                    ->options([
                                        'nilai' => 'Total Nilai (Prestasi)',
                                        'jarak' => 'Jarak ke Sekolah (Zonasi)'
                                    ])
                                    ->required()
                                    ->default('jarak'),
                            ]),
                        Forms\Components\Toggle::make('status')
                            ->label('Status Aktif')
                            ->required()
                            ->default(true),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('schoolInfo.nama_sekolah')
                    ->label('Sekolah')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('academicYear.nama')
                    ->label('Tahun')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Jalur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('dasar_seleksi')
                    ->label('Dasar Seleksi')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'nilai' => 'Nilai',
                        'jarak' => 'Jarak',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'nilai' => 'success',
                        'jarak' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('kuota')
                    ->label('Kuota')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_info_id')
                    ->label('Filter Sekolah')
                    ->relationship('schoolInfo', 'nama_sekolah')
                    ->visible(fn () => auth()->user()->school_info_id === null),
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Filter Tahun Pelajaran')
                    ->relationship('academicYear', 'nama'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(fn () => auth()->user()->hasRole('input_peserta')),
                Tables\Actions\ViewAction::make()
                    ->visible(fn () => auth()->user()->hasRole('input_peserta')),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn () => auth()->user()->hasRole('input_peserta')),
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
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

        // Filter per Sekolah (Multi-Tenancy)
        if ($user->hasAnyRole(['admin_sekolah', 'input_peserta']) && $user->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        // Filter per Tahun Ajaran (Default Active Year)
        if ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return !auth()->user()->hasRole('input_peserta');
    }

    public static function canEdit($record): bool
    {
        return !auth()->user()->hasRole('input_peserta');
    }

    public static function canDelete($record): bool
    {
        return !auth()->user()->hasRole('input_peserta');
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
            'index' => Pages\ListAdmissionPaths::route('/'),
            'create' => Pages\CreateAdmissionPath::route('/create'),
            'edit' => Pages\EditAdmissionPath::route('/{record}/edit'),
        ];
    }
}
