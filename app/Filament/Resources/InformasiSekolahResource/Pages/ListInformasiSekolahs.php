<?php

namespace App\Filament\Resources\InformasiSekolahResource\Pages;

use App\Filament\Resources\InformasiSekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInformasiSekolahs extends ListRecords
{
    protected static string $resource = InformasiSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
