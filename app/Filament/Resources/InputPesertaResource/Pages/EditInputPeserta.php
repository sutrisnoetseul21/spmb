<?php

namespace App\Filament\Resources\InputPesertaResource\Pages;

use App\Filament\Resources\InputPesertaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInputPeserta extends EditRecord
{
    protected static string $resource = InputPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
