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
        Schema::table('admission_paths', function (Blueprint $table) {
            $table->integer('urutan')->default(1)->after('dasar_seleksi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_paths', function (Blueprint $table) {
            $table->dropColumn('urutan');
        });
    }
};
