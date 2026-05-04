<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'students',
            'admission_paths',
            'ppdb_schedules',
            'distance_ranges',
            'score_ranges',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('academic_year_id')
                    ->nullable()
                    ->constrained('academic_years')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'students',
            'admission_paths',
            'ppdb_schedules',
            'distance_ranges',
            'score_ranges',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('academic_year_id');
            });
        }
    }
};
