<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_infos', function (Blueprint $table) {
            $table->string('nip_ks')->nullable()->after('kepala_sekolah');
            $table->string('nama_ketua_panitia')->nullable()->after('nip_ks');
            $table->string('nip_ketua_panitia')->nullable()->after('nama_ketua_panitia');
        });
    }

    public function down(): void
    {
        Schema::table('school_infos', function (Blueprint $table) {
            $table->dropColumn(['nip_ks', 'nama_ketua_panitia', 'nip_ketua_panitia']);
        });
    }
};
