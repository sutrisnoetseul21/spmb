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
        Schema::table('path_change_histories', function (Blueprint $table) {
            $table->string('old_no_pendaftaran')->nullable()->after('old_path_id');
            $table->string('new_no_pendaftaran')->nullable()->after('new_path_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('path_change_histories', function (Blueprint $table) {
            $table->dropColumn(['old_no_pendaftaran', 'new_no_pendaftaran']);
        });
    }
};
