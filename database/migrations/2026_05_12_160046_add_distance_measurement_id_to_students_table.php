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
        Schema::table('students', function (Blueprint $blueprint) {
            $blueprint->foreignId('distance_measurement_id')->nullable()->after('admission_path_id')->constrained('distance_measurements')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $blueprint) {
            $blueprint->dropConstrainedForeignId('distance_measurement_id');
        });
    }
};
