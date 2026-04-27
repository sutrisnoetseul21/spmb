<?php

namespace App\Filament\Resources\AdmissionPathResource\Pages;

use App\Filament\Resources\AdmissionPathResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdmissionPath extends EditRecord
{
    protected static string $resource = AdmissionPathResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
