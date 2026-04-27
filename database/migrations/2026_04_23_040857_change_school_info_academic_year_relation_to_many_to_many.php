<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hapus kolom academic_year_id dari school_infos
        Schema::table('school_infos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('academic_year_id');
        });

        // 2. Buat tabel pivot untuk relasi Many-to-Many
        Schema::create('academic_year_school_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_info_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_year_school_info');

        Schema::table('school_infos', function (Blueprint $table) {
            $table->foreignId('academic_year_id')
                ->nullable()
                ->constrained('academic_years')
                ->nullOnDelete();
        });
    }
};
