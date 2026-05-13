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
        if (!Schema::hasTable('distance_measurements')) {
            Schema::create('distance_measurements', function (Blueprint $column) {
                $column->id();
                $column->string('registration_code', 10)->unique(); // ID Jarak (6-10 chars)
                $column->foreignId('school_info_id')->constrained('school_infos')->onDelete('cascade');
                $column->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
                
                // Student Data (Reference)
                $column->string('nama_lengkap');
                $column->string('nik', 16)->nullable();
                $column->string('nisn', 10)->nullable();
                $column->foreignId('school_of_origin_id')->nullable()->constrained('school_of_origins')->onDelete('set null');
                
                // Distance Data
                $column->integer('jarak_meter');
                $column->string('bukti_jarak')->nullable();
                
                // Status & Tracking
                $column->boolean('is_used')->default(false); // Status: sudah dipakai di pendaftaran
                $column->string('source')->default('ukur_jarak'); // Source: ukur_jarak, pendaftaran, pindah_jalur
                $column->text('keterangan')->nullable();
                
                $column->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
                $column->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distance_measurements');
    }
};
