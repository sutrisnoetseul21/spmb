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
            $table->integer('kuota_persen')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_paths', function (Blueprint $table) {
            $table->integer('kuota_persen')->nullable(false)->change();
        });
    }
};
