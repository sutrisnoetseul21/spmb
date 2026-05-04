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
            $table->string('no_kk')->nullable()->after('nik');
            $table->string('no_reg_akta')->nullable()->after('no_kk');
            $table->integer('anak_ke')->nullable()->after('jumlah_saudara_kandung');
            $table->string('tempat_tinggal')->nullable()->after('kodepos');
            $table->string('mode_transportasi')->nullable()->after('tempat_tinggal');
            $table->boolean('punya_kip')->default(false)->after('waktu_tempuh_menit');
            $table->boolean('penerima_kip')->default(false)->after('punya_kip');
            $table->string('alasan_menolak_pip')->nullable()->after('penerima_kip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['no_kk', 'no_reg_akta', 'anak_ke', 'tempat_tinggal', 'mode_transportasi', 'punya_kip', 'penerima_kip', 'alasan_menolak_pip']);
        });
    }
};
