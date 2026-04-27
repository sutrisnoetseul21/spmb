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
            // Drop the global unique constraint on no_pendaftaran
            $table->dropUnique('students_no_pendaftaran_unique');
            
            // Add a composite unique index for (school_info_id, no_pendaftaran)
            // This allows same no_pendaftaran across different schools
            $table->unique(['school_info_id', 'no_pendaftaran'], 'students_school_no_pendaftaran_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_school_no_pendaftaran_unique');
            $table->unique('no_pendaftaran', 'students_no_pendaftaran_unique');
        });
    }
};
