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
        Schema::table('note_messages', function (Blueprint $table) {
            $table->string('reply_to_id', 64)->nullable()->after('read_at');
            $table->text('encrypted_reply_sender')->nullable()->after('reply_to_id');
            $table->text('encrypted_reply_snippet')->nullable()->after('encrypted_reply_sender');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('note_messages', function (Blueprint $table) {
            $table->dropColumn(['reply_to_id', 'encrypted_reply_sender', 'encrypted_reply_snippet']);
        });
    }
};
