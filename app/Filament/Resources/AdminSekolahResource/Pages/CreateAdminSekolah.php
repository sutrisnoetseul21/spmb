<?php

namespace App\Filament\Resources\AdminSekolahResource\Pages;

use App\Filament\Resources\AdminSekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAdminSekolah extends CreateRecord
{
    protected static string $resource = AdminSekolahResource::class;

    protected function afterCreate(): void
    {
        $this->record->assignRole('admin_sekolah');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
