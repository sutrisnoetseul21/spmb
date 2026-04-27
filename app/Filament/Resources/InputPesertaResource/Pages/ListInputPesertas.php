<?php

namespace App\Filament\Resources\InputPesertaResource\Pages;

use App\Filament\Resources\InputPesertaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInputPesertas extends ListRecords
{
    protected static string $resource = InputPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
