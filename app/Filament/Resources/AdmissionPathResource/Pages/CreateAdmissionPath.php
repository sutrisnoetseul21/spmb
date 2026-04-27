<?php

namespace App\Filament\Resources\AdmissionPathResource\Pages;

use App\Filament\Resources\AdmissionPathResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAdmissionPath extends CreateRecord
{
    protected static string $resource = AdmissionPathResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
