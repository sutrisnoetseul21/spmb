<?php

namespace App\Filament\Resources\ScoreRangeResource\Pages;

use App\Filament\Resources\ScoreRangeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageScoreRanges extends ManageRecords
{
    protected static string $resource = ScoreRangeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
