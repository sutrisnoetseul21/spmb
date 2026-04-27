<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InputPesertaResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InputPesertaResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';
    protected static ?string $navigationLabel = 'Akun Input Peserta';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'akun-input-peserta';

    protected static ?string $modelLabel = 'Inputer';
    protected static ?string $pluralModelLabel = 'Akun Input Peserta';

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
                            ->default(fn () => auth()->user()->school_info_id)
                            ->required()
                            ->disabled(fn () => auth()->user()->school_info_id !== null)
                            ->dehydrated(),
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
                    ->visible(fn () => auth()->user()->school_info_id === null)
                    ->searchable()
                    ->sortable(),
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
                    ->relationship('schoolInfo', 'nama_sekolah')
                    ->visible(fn () => auth()->user()->school_info_id === null),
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
        $query = parent::getEloquentQuery()->role('input_peserta');
        
        if (auth()->user()->school_info_id !== null) {
            $query->where('school_info_id', auth()->user()->school_info_id);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInputPesertas::route('/'),
            'create' => Pages\CreateInputPeserta::route('/create'),
            'edit' => Pages\EditInputPeserta::route('/{record}/edit'),
        ];
    }
}
