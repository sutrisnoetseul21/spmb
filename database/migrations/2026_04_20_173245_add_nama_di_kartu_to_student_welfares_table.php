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
        Schema::table('student_welfares', function (Blueprint $table) {
            $table->string('nama_di_kartu')->nullable()->after('nomor_kartu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_welfares', function (Blueprint $table) {
            $table->dropColumn('nama_di_kartu');
        });
    }
};
