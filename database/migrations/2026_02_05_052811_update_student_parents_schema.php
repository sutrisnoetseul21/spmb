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
            // Ayah
            $table->year('tahun_lahir_ayah')->nullable()->after('nik_ayah');
            $table->string('pendidikan_ayah')->nullable()->after('tahun_lahir_ayah');

            // Ibu
            $table->year('tahun_lahir_ibu')->nullable()->after('nik_ibu');
            $table->string('pendidikan_ibu')->nullable()->after('tahun_lahir_ibu');

            // Wali
            $table->year('tahun_lahir_wali')->nullable()->after('nik_wali');
            $table->string('pendidikan_wali')->nullable()->after('tahun_lahir_wali');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_parents', function (Blueprint $table) {
            $table->dropColumn([
                'tahun_lahir_ayah',
                'pendidikan_ayah',
                'tahun_lahir_ibu',
                'pendidikan_ibu',
                'tahun_lahir_wali',
                'pendidikan_wali'
            ]);
        });
    }
};
