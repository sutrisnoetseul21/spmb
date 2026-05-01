<?php

namespace App\Filament\Resources\AdmissionPathResource\Pages;

use App\Filament\Resources\AdmissionPathResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

use Filament\Support\Facades\FilamentView;

class ListAdmissionPaths extends ListRecords
{
    protected static string $resource = AdmissionPathResource::class;

    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'tables::toolbar.search.before',
            fn () => view('filament.pages.admission-paths-school-filter'),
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
