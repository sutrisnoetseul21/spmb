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
        Schema::table('school_infos', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('nama_sekolah');
            $table->string('domain')->unique()->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('school_infos', function (Blueprint $table) {
            $table->dropColumn(['slug', 'domain']);
        });
    }
};
