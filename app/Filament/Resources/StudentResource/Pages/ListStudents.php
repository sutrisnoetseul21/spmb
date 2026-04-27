<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'tables::toolbar.search.before',
            fn () => view('filament.pages.students-jalur-filter'),
            scopes: static::class,
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
