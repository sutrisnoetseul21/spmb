<?php

namespace App\Filament\Resources\AdminSekolahResource\Pages;

use App\Filament\Resources\AdminSekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminSekolah extends EditRecord
{
    protected static string $resource = AdminSekolahResource::class;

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
