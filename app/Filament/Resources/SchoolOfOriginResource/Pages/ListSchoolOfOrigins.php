<?php

namespace App\Filament\Resources\SchoolOfOriginResource\Pages;

use App\Filament\Resources\SchoolOfOriginResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSchoolOfOrigins extends ListRecords
{
    protected static string $resource = SchoolOfOriginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat'),
        ];
    }
}
