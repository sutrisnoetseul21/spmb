<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VerificationResource\Pages;
use App\Filament\Resources\VerificationResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VerificationResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static ?string $navigationLabel = 'Verifikasi Berkas';
    protected static ?string $navigationGroup = 'Manajemen Pendaftaran';
    protected static ?int $navigationSort = 2;
    protected static ?string $pluralLabel = 'Verifikasi Pendaftaran';
    protected static ?string $modelLabel = 'Pendaftaran (Draft)';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'panitia_verifikator']);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status_seleksi', 'draft');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_pendaftaran')->searchable(),
                Tables\Columns\TextColumn::make('nisn')->searchable(),
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('admissionPath.nama')->label('Jalur')->badge(),
                Tables\Columns\TextColumn::make('status_seleksi')->badge()->color('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('admission_path_id')
                    ->relationship('admissionPath', 'nama')
                    ->label('Jalur'),
            ])
            ->actions([
                Tables\Actions\Action::make('verify')
                    ->label('Verifikasi')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->action(fn (Student $record) => $record->update(['status_seleksi' => 'verified'])),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->form([
                        Forms\Components\Textarea::make('catatan_verifikasi')
                            ->label('Catatan Penolakan / Perbaikan')
                            ->required(),
                    ])
                    ->action(function (Student $record, array $data): void {
                        $record->update([
                            'status_seleksi' => 'rejected',
                            'catatan_verifikasi' => $data['catatan_verifikasi'],
                        ]);
                    }),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('verify_bulk')
                        ->label('Verifikasi Terpilih')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation()
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['status_seleksi' => 'verified'])),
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
            'index' => Pages\ListVerifications::route('/'),
            // We disable create here as this is only for verification
            'edit' => Pages\EditVerification::route('/{record}/edit'),
        ];
    }
}
