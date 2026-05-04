<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\SchoolInfo;
use App\Models\AcademicYear;

class WelcomeBanner extends Widget
{
    protected static string $view = 'filament.widgets.welcome-banner';

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    public function getSchool()
    {
        $user = auth()->user();
        if ($user->school_info_id) {
            return SchoolInfo::find($user->school_info_id);
        }
        return null;
    }

    public function getAcademicYear()
    {
        return AcademicYear::where('is_aktif', true)->first();
    }
}
