<?php

namespace App\Filament\Resources\AdminSekolahResource\Pages;

use App\Filament\Resources\AdminSekolahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminSekolahs extends ListRecords
{
    protected static string $resource = AdminSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
