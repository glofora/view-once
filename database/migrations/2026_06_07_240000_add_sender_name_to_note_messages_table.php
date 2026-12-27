<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('note_messages', 'encrypted_sender_name')) {
            return;
        }

        Schema::table('note_messages', function (Blueprint $table) {
            $table->text('encrypted_sender_name')->nullable()->after('sender_id');
        });
    }

    public function down(): void
    {
        Schema::table('note_messages', function (Blueprint $table) {
            $table->dropColumn('encrypted_sender_name');
        });
    }
};
