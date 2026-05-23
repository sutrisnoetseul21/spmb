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
        Schema::table('admission_paths', function (Blueprint $table) {
            $table->string('prefix_panitia')->nullable()->after('dasar_seleksi');
            $table->string('prefix_mandiri')->nullable()->after('prefix_panitia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_paths', function (Blueprint $table) {
            $table->dropColumn(['prefix_panitia', 'prefix_mandiri']);
        });
    }
};
