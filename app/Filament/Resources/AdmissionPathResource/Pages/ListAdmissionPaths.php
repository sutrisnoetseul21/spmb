<?php

namespace App\Filament\Resources\AdmissionPathResource\Pages;

use App\Filament\Resources\AdmissionPathResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdmissionPaths extends ListRecords
{
    protected static string $resource = AdmissionPathResource::class;

    public function boot(): void
    {
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            'tables::toolbar.search.before',
            fn () => view('filament.pages.quota-warning'),
            scopes: static::class,
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Jalur SPMB'),
        ];
    }
}
