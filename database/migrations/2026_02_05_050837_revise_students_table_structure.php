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
            $table->dropColumn('alamat_lengkap');

            $table->string('no_pendaftaran', 20)->unique()->after('id')->nullable(); // Nullable initially to ease migration, but logic should handle it

            // Address Breakdown
            $table->string('alamat_jalan')->nullable()->after('tanggal_lahir');
            $table->string('dusun')->nullable()->after('alamat_jalan');
            $table->string('rt', 5)->nullable()->after('dusun');
            $table->string('rw', 5)->nullable()->after('rt');
            $table->string('desa_kelurahan')->nullable()->after('rw');
            $table->string('kecamatan')->nullable()->after('desa_kelurahan');
            $table->string('kabupaten_kota')->nullable()->after('kecamatan');
            $table->string('provinsi')->nullable()->after('kabupaten_kota');
            $table->string('kodepos', 10)->nullable()->after('provinsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->text('alamat_lengkap')->nullable();
            $table->dropColumn([
                'no_pendaftaran',
                'alamat_jalan',
                'dusun',
                'rt',
                'rw',
                'desa_kelurahan',
                'kecamatan',
                'kabupaten_kota',
                'provinsi',
                'kodepos'
            ]);
        });
    }
};
