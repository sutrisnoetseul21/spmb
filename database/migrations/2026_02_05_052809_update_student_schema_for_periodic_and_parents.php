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
        Schema::table('students', function (Blueprint $table) {
            // Contact
            $table->string('email')->nullable()->after('no_hp_ortu');
            $table->string('no_telp_rumah')->nullable()->after('email');

            // Periodic Data
            $table->integer('tinggi_badan')->nullable()->comment('cm')->after('jarak_sekolah_meter');
            $table->integer('berat_badan')->nullable()->comment('kg')->after('tinggi_badan');
            $table->integer('lingkar_kepala')->nullable()->comment('cm')->after('berat_badan');
            $table->integer('waktu_tempuh_menit')->nullable()->after('lingkar_kepala');
            $table->integer('jumlah_saudara_kandung')->nullable()->after('waktu_tempuh_menit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'no_telp_rumah',
                'tinggi_badan',
                'berat_badan',
                'lingkar_kepala',
                'waktu_tempuh_menit',
                'jumlah_saudara_kandung'
            ]);
        });
    }
};
