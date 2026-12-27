<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['notes', 'note_messages'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->unsignedInteger('file_size')->nullable());
        }

        Schema::create('attachment_downloads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('session_hash', 64)->index();
            $table->timestamp('expires_at')->index();
            $table->string('file_hash', 64)->nullable()->index();
            $table->longText('encrypted_file_data');
            $table->text('encrypted_context');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachment_downloads');
        foreach (['notes', 'note_messages'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('file_size'));
        }
    }
};
