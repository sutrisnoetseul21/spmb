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
            $table->integer('daya_tampung')->default(0)->after('akreditasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('school_infos', function (Blueprint $table) {
            $table->dropColumn('daya_tampung');
        });
    }
};
