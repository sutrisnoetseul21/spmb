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
        // To be safe and avoid sqlite drop column issues if any, we'll just drop and recreate or drop specific columns
        // Since we are moving to PostgreSQL, dropColumn is safe.
        Schema::table('ppdb_schedules', function (Blueprint $table) {
            $table->dropColumn(['nama_tahap', 'tanggal_mulai', 'tanggal_selesai']);
            
            $table->date('tgl_pendaftaran_mulai')->nullable();
            $table->date('tgl_pendaftaran_selesai')->nullable();
            
            $table->date('tgl_analisis_mulai')->nullable();
            $table->date('tgl_analisis_selesai')->nullable();
            
            $table->date('tgl_pengumuman')->nullable();
            
            $table->date('tgl_daftar_ulang_mulai')->nullable();
            $table->date('tgl_daftar_ulang_selesai')->nullable();
            
            $table->date('tgl_awal_tahun')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_schedules', function (Blueprint $table) {
            $table->string('nama_tahap')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            
            $table->dropColumn([
                'tgl_pendaftaran_mulai', 'tgl_pendaftaran_selesai',
                'tgl_analisis_mulai', 'tgl_analisis_selesai',
                'tgl_pengumuman',
                'tgl_daftar_ulang_mulai', 'tgl_daftar_ulang_selesai',
                'tgl_awal_tahun'
            ]);
        });
    }
};
