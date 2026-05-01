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
        Schema::table('ppdb_schedules', function (Blueprint $table) {
            $table->date('tgl_pendaftaran_1')->nullable()->after('tgl_pendaftaran_selesai');
            $table->date('tgl_pendaftaran_2')->nullable()->after('tgl_pendaftaran_1');
            $table->date('tgl_pendaftaran_3')->nullable()->after('tgl_pendaftaran_2');
            
            $table->date('tgl_daftar_ulang_1')->nullable()->after('tgl_daftar_ulang_selesai');
            $table->date('tgl_daftar_ulang_2')->nullable()->after('tgl_daftar_ulang_1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3',
                'tgl_daftar_ulang_1', 'tgl_daftar_ulang_2'
            ]);
        });
    }
};
