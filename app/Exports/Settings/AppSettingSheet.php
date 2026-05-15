<?php

namespace App\Exports\Settings;

use App\Models\AppSetting;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AppSettingSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return AppSetting::select('id', 'key', 'value', 'type', 'created_at', 'updated_at')->get();
    }

    public function title(): string
    {
        return 'Settings';
    }

    public function headings(): array
    {
        return ['id', 'key', 'value', 'type', 'created_at', 'updated_at'];
    }
}
