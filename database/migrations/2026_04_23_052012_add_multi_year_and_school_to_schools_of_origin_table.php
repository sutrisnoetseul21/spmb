<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_of_origins', function (Blueprint $table) {
            $table->foreignId('school_info_id')->nullable()->constrained('school_infos')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('school_of_origins', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_info_id');
            $table->dropConstrainedForeignId('academic_year_id');
        });
    }
};
