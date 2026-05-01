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
        Schema::table('student_grades', function (Blueprint $table) {
            $table->decimal('nilai_tka', 8, 2)->nullable()->after('rata_rata_rapor');
        });

        Schema::table('student_achievements', function (Blueprint $table) {
            $table->string('file_piagam')->nullable()->after('skor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_achievements', function (Blueprint $table) {
            $table->dropColumn('file_piagam');
        });

        Schema::table('student_grades', function (Blueprint $table) {
            $table->dropColumn('nilai_tka');
        });
    }
};
