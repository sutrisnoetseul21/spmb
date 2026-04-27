<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminSekolahResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AdminSekolahResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Akun Admin Sekolah';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'akun-admin-sekolah';

    protected static ?string $modelLabel = 'Admin Sekolah';
    protected static ?string $pluralModelLabel = 'Akun Admin Sekolah';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('school_info_id')
                            ->label('Sekolah (NPSN)')
                            ->relationship('schoolInfo', 'nama_sekolah')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama_sekolah} ({$record->npsn})")
                            ->searchable()
                            ->required()
                            ->helperText('Cari sekolah berdasarkan Nama atau NPSN.'),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->confirmed()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create'),
                        Forms\Components\TextInput::make('password_confirmation')
                            ->label('Konfirmasi Password')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->dehydrated(false),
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
                Tables\Columns\TextColumn::make('schoolInfo.npsn')
                    ->label('NPSN')
                    ->badge(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_info_id')
                    ->label('Filter Sekolah')
                    ->relationship('schoolInfo', 'nama_sekolah'),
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
        return parent::getEloquentQuery()->role('admin_sekolah');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminSekolahs::route('/'),
            'create' => Pages\CreateAdminSekolah::route('/create'),
            'edit' => Pages\EditAdminSekolah::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('superadmin');
    }
}
