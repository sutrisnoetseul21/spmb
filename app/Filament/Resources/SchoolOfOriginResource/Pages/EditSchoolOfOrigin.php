<?php

namespace App\Filament\Resources\SchoolOfOriginResource\Pages;

use App\Filament\Resources\SchoolOfOriginResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSchoolOfOrigin extends EditRecord
{
    protected static string $resource = SchoolOfOriginResource::class;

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
