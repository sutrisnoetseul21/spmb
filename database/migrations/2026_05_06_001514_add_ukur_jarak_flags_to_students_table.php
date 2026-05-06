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
        Schema::table('students', function (Blueprint $table) {
            $table->boolean('is_ukur_jarak')->default(false)->after('status_seleksi');
            $table->boolean('is_ukur_jarak_used')->default(false)->after('is_ukur_jarak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['is_ukur_jarak', 'is_ukur_jarak_used']);
        });
    }
};
