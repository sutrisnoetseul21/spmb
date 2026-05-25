<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Drop the old constraint
            $table->dropUnique('students_school_no_pendaftaran_unique');
            
            // Add the new constraint with academic_year_id
            $table->unique(['school_info_id', 'academic_year_id', 'no_pendaftaran'], 'students_school_academic_no_pendaftaran_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_school_academic_no_pendaftaran_unique');
            $table->unique(['school_info_id', 'no_pendaftaran'], 'students_school_no_pendaftaran_unique');
        });
    }
};
