<?php

namespace App\Filament\Widgets;

use App\Models\AdmissionPath;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PanitiaStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        // Only show for Panitia Input and Super Admin, but mainly for Panitia context
        return auth()->user()->hasRole(['panitia_input', 'super_admin']);
    }

    protected function getStats(): array
    {
        // If super admin, show total. If panitia, show own stats.
        $query = Student::query();
        $allStudentsCount = Student::count();
        $totalDayaTampung = AdmissionPath::where('status', true)->sum('kuota');

        if (auth()->user()->hasRole('panitia_input') && !auth()->user()->hasRole('super_admin')) {
            $query->where('created_by', auth()->id());
        }

        return [
            Stat::make('Total Daya Tampung', $totalDayaTampung . ' Siswa')
                ->description('Total kapasitas semua jalur pendaftaran')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),

            Stat::make('Sisa Kuota Total', ($totalDayaTampung - $allStudentsCount) . ' Siswa')
                ->description('Kapasitas yang masih tersedia')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($totalDayaTampung > $allStudentsCount ? 'success' : 'danger'),

            Stat::make('Total Siswa Diinput', $query->count())
                ->description('Total data siswa yang Anda input')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
        ];
    }
}
