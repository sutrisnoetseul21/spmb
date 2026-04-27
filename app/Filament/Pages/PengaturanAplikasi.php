<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class PengaturanAplikasi extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Aplikasi';
    protected static ?string $navigationGroup = 'Pengaturan PPDB';
    protected static ?int    $navigationSort  = 4;
    protected static ?string $title           = 'Pengaturan Aplikasi & Antarmuka';

    protected static string $view = 'filament.pages.pengaturan-aplikasi';
}
