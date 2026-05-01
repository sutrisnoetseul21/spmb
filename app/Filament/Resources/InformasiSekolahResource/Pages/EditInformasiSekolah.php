<?php

namespace App\Filament\Resources\InformasiSekolahResource\Pages;

use App\Filament\Resources\InformasiSekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInformasiSekolah extends EditRecord
{
    protected static string $resource = InformasiSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
