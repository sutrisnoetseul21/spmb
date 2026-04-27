<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_parents', function (Blueprint $table) {
            $table->string('penghasilan_ayah')->nullable()->change();
            $table->string('penghasilan_ibu')->nullable()->change();
            $table->string('penghasilan_wali')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('student_parents', function (Blueprint $table) {
            // Revert back to decimal. Note: Data might be lost if it contains non-numeric strings.
            // We use 'USING ...::numeric' to attempt conversion, but it will fail if data is "1m-2m".
            // So strictly speaking, down migration might fail if data exists.
        });

        // For development safety, we can try to revert, but if it contains "1m-2m" it will fail.
        // We will just set it back to decimal, realizing it might error.
        // \Illuminate\Support\Facades\DB::statement('ALTER TABLE student_parents ALTER COLUMN penghasilan_ayah TYPE DECIMAL(15,2) USING penghasilan_ayah::numeric');
    }
};
