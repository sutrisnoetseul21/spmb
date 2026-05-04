<?php

namespace App\Filament\Resources\SuperadminResource\Pages;

use App\Filament\Resources\SuperadminResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSuperadmin extends CreateRecord
{
    protected static string $resource = SuperadminResource::class;

    protected function afterCreate(): void
    {
        $this->record->assignRole('superadmin');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
