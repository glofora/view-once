<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('note_messages', function (Blueprint $table) {
            $table->text('encrypted_file_mime')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep the wider column to avoid truncating encrypted values on rollback.
    }
};
