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
    protected static ?string $slug = 'school-info-details';

    protected static ?string $modelLabel = 'Informasi Sekolah';
    protected static ?string $pluralModelLabel = 'Informasi Sekolah';

    // ... (rest of the methods omitted for brevity)

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
