<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InformasiSekolahResource\Pages;
use App\Models\SchoolInfo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InformasiSekolahResource extends Resource
{
    protected static ?string $model = SchoolInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationLabel = 'Informasi Sekolah';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'informasi-sekolah';

    protected static ?string $modelLabel = 'Informasi Sekolah';
    protected static ?string $pluralModelLabel = 'Informasi Sekolah';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('nama_sekolah')
                            ->label('Nama Sekolah')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('npsn')
                            ->label('NPSN')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat (Jalan/Dusun)')
                            ->required()
                            ->rows(2),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kode_pos')
                                    ->label('Kode Pos'),
                                Forms\Components\TextInput::make('telepon')
                                    ->label('No WA')
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->required(),
                                Forms\Components\TextInput::make('daya_tampung')
                                    ->label('Jumlah Daya Tampung')
                                    ->numeric()
                                    ->required()
                                    ->helperText('Total daya tampung seluruh siswa baru.'),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_sekolah')
                    ->label('Nama Sekolah')
                    ->searchable(),
                Tables\Columns\TextColumn::make('npsn')
                    ->label('NPSN')
                    ->badge(),
                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->limit(50),
                Tables\Columns\TextColumn::make('telepon')
                    ->label('No WA'),
                Tables\Columns\TextColumn::make('daya_tampung')
                    ->label('Daya Tampung')
                    ->numeric(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(fn () => auth()->user()->hasRole('input_peserta')),
                Tables\Actions\ViewAction::make()
                    ->visible(fn () => auth()->user()->hasRole('input_peserta')),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        if (auth()->user()->hasAnyRole(['admin_sekolah', 'input_peserta'])) {
            $query->where('id', auth()->user()->school_info_id);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInformasiSekolahs::route('/'),
            'edit' => Pages\EditInformasiSekolah::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return !auth()->user()->hasRole('input_peserta');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'input_peserta']);
    }
}
