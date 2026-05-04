<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah school_info_id ke users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_info_id')
                ->nullable()
                ->after('id')
                ->constrained('school_infos')
                ->nullOnDelete();
        });

        // 2. Tambah school_info_id ke tabel transaksional
        $tables = [
            'students',
            'admission_paths',
            'ppdb_schedules',
            'distance_ranges',
            'score_ranges',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('school_info_id')
                    ->nullable()
                    ->constrained('school_infos')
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
                $table->dropConstrainedForeignId('school_info_id');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_info_id');
        });
    }
};
