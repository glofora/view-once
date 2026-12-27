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
        Schema::table('notes', function (Blueprint $table) {
            $table->longText('encrypted_file_data')->nullable();
            $table->text('encrypted_file_name')->nullable();
            $table->text('encrypted_file_mime')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['encrypted_file_data', 'encrypted_file_name', 'encrypted_file_mime']);
        });
    }
};
