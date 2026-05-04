<?php

namespace App\Filament\Resources\DistanceRangeResource\Pages;

use App\Filament\Resources\DistanceRangeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDistanceRanges extends ManageRecords
{
    protected static string $resource = DistanceRangeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
