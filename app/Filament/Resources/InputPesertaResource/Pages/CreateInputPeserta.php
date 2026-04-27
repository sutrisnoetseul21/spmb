<?php

namespace App\Filament\Resources\InputPesertaResource\Pages;

use App\Filament\Resources\InputPesertaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInputPeserta extends CreateRecord
{
    protected static string $resource = InputPesertaResource::class;

    protected function afterCreate(): void
    {
        $this->record->assignRole('input_peserta');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
