<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolInfoResource\Pages;
use App\Filament\Resources\SchoolInfoResource\RelationManagers;
use App\Models\SchoolInfo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SchoolInfoResource extends Resource
{
    protected static ?string $model = SchoolInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationLabel = 'Pengaturan Sekolah';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'pengaturan-sekolah';

    protected static ?string $modelLabel = 'Pengaturan Sekolah';
    protected static ?string $pluralModelLabel = 'Pengaturan Sekolah';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\CheckboxList::make('academicYears')
                            ->label('Tahun Pelajaran Aktif')
                            ->relationship('academicYears', 'nama')
                            ->columns(3)
                            ->required()
                            ->helperText('Pilih satu atau lebih tahun ajaran di mana sekolah ini akan muncul.'),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nama_sekolah')
                                    ->label('Nama Sekolah')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('npsn')
                                    ->label('NPSN')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                            ]),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Untuk akses dev: /s/slug-sekolah. Contoh: smpn3kedungreja')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('domain')
                                    ->label('Domain Publik')
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Domain lengkap. Contoh: spmb.smpn3kedungreja.sch.id')
                                    ->maxLength(255),
                            ]),
                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat (Jalan/Dusun)')
                            ->required()
                            ->rows(2),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kelurahan')
                                    ->label('Desa/Kelurahan')
                                    ->required(),
                                Forms\Components\TextInput::make('kecamatan')
                                    ->label('Kecamatan')
                                    ->required(),
                                Forms\Components\TextInput::make('kabupaten_kota')
                                    ->label('Kabupaten/Kota')
                                    ->required(),
                                Forms\Components\TextInput::make('provinsi')
                                    ->label('Provinsi')
                                    ->required(),
                            ]),
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('kode_pos')
                                    ->label('Kode Pos'),
                                Forms\Components\TextInput::make('telepon')
                                    ->label('Telepon/WA'),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email(),
                            ]),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('daya_tampung')
                                    ->label('Total Daya Tampung (DT)')
                                    ->numeric()
                                    ->default(0)
                                    ->required()
                                    ->helperText('Total daya tampung seluruh siswa baru. Jumlah Kelas = DT ÷ 32'),
                                Forms\Components\Placeholder::make('total_kelas_preview')
                                    ->label('Estimasi Jumlah Kelas')
                                    ->content(fn ($record) => $record?->daya_tampung ? ceil($record->daya_tampung / 32) . ' Kelas' : '-'),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYears.nama')
                    ->label('Tahun Pelajaran')
                    ->badge()
                    ->color('info')
                    ->separator(','),
                Tables\Columns\TextColumn::make('nama_sekolah')
                    ->label('Nama Sekolah')
                    ->searchable(),
                Tables\Columns\TextColumn::make('npsn')
                    ->label('NPSN')
                    ->copyable(),
                Tables\Columns\TextColumn::make('domain')
                    ->label('Domain')
                    ->copyable()
                    ->placeholder('Belum diatur')
                    ->color('info'),
                Tables\Columns\TextColumn::make('kecamatan')
                    ->label('Kecamatan'),
                Tables\Columns\TextColumn::make('daya_tampung')
                    ->label('Daya Tampung')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_kelas')
                    ->label('Jml Kelas')
                    ->getStateUsing(fn ($record) => $record->daya_tampung > 0 ? ceil($record->daya_tampung / 32) : '-'),
                Tables\Columns\TextColumn::make('kabupaten_kota')
                    ->label('Kab/Kota'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_years')
                    ->label('Filter Tahun Pelajaran')
                    ->relationship('academicYears', 'nama'),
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

    public static function getEloquentQuery(): Builder
    {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        
        return parent::getEloquentQuery()
            ->where(function ($query) use ($activeYear) {
                if ($activeYear) {
                    $query->whereHas('academicYears', function ($q) use ($activeYear) {
                        $q->where('academic_years.id', $activeYear->id);
                    });
                }
            });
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
            'index' => Pages\ListSchoolInfos::route('/'),
            'create' => Pages\CreateSchoolInfo::route('/create'),
            'edit' => Pages\EditSchoolInfo::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('superadmin');
    }
}
