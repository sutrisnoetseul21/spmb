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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_path_id')->constrained('admission_paths');
            $table->foreignId('created_by')->constrained('users');
            $table->string('nisn', 10)->unique();
            $table->string('nik', 16);
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat_lengkap'); // Combined address for simplicity unless detailed needed
            $table->decimal('koordinat_lintang', 10, 7)->nullable();
            $table->decimal('koordinat_bujur', 10, 7)->nullable();
            $table->integer('jarak_sekolah_meter')->nullable();
            $table->date('tanggal_terbit_kk')->nullable();
            $table->string('no_hp_ortu')->nullable();
            $table->enum('status_seleksi', ['draft', 'verified', 'accepted', 'rejected', 'reserve'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
