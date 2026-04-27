<?php

namespace App\Filament\Resources\SchoolOfOriginResource\Pages;

use App\Filament\Resources\SchoolOfOriginResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSchoolOfOrigin extends CreateRecord
{
    protected static string $resource = SchoolOfOriginResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
