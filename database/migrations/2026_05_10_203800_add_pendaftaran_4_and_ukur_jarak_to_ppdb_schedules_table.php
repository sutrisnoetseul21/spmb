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
            $table->date('tgl_pendaftaran_4')->nullable()->after('tgl_pendaftaran_3');
            $table->date('tgl_ukur_jarak_1')->nullable()->after('tgl_pendaftaran_4');
            $table->date('tgl_ukur_jarak_2')->nullable()->after('tgl_ukur_jarak_1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_schedules', function (Blueprint $table) {
            $table->dropColumn(['tgl_pendaftaran_4', 'tgl_ukur_jarak_1', 'tgl_ukur_jarak_2']);
        });
    }
};
