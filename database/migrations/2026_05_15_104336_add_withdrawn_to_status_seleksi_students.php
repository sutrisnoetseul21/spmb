<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For PostgreSQL, we need to drop the old check constraint and add a new one
        if (config('database.default') === 'pgsql') {
            DB::statement("ALTER TABLE students DROP CONSTRAINT IF EXISTS students_status_seleksi_check");
            DB::statement("ALTER TABLE students ADD CONSTRAINT students_status_seleksi_check CHECK (status_seleksi IN ('draft', 'verified', 'accepted', 'rejected', 'reserve', 'withdrawn'))");
        } else {
            // For MySQL, we can just change the enum
            DB::statement("ALTER TABLE students MODIFY COLUMN status_seleksi ENUM('draft', 'verified', 'accepted', 'rejected', 'reserve', 'withdrawn') DEFAULT 'draft'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('database.default') === 'pgsql') {
            DB::statement("ALTER TABLE students DROP CONSTRAINT IF EXISTS students_status_seleksi_check");
            DB::statement("ALTER TABLE students ADD CONSTRAINT students_status_seleksi_check CHECK (status_seleksi IN ('draft', 'verified', 'accepted', 'rejected', 'reserve'))");
        } else {
            DB::statement("ALTER TABLE students MODIFY COLUMN status_seleksi ENUM('draft', 'verified', 'accepted', 'rejected', 'reserve') DEFAULT 'draft'");
        }
    }
};
