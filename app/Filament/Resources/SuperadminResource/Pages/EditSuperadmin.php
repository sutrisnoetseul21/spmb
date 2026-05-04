<?php

namespace App\Filament\Resources\SuperadminResource\Pages;

use App\Filament\Resources\SuperadminResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSuperadmin extends EditRecord
{
    protected static string $resource = SuperadminResource::class;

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
