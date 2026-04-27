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
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->decimal('rata_rata_rapor', 5, 2)->nullable();
            $table->decimal('nilai_tka_mtk', 5, 2)->nullable();
            $table->decimal('nilai_tka_bindo', 5, 2)->nullable();
            $table->decimal('skor_prestasi', 5, 2)->default(0);
            $table->decimal('skor_akhir', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
