<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notes') && !Schema::hasColumn('notes', 'file_hash')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->string('file_hash', 64)->nullable()->index()->after('encrypted_file_mime');
            });
        }

        if (Schema::hasTable('note_messages') && !Schema::hasColumn('note_messages', 'file_hash')) {
            Schema::table('note_messages', function (Blueprint $table) {
                $table->string('file_hash', 64)->nullable()->index()->after('encrypted_file_mime');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notes') && Schema::hasColumn('notes', 'file_hash')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->dropColumn('file_hash');
            });
        }

        if (Schema::hasTable('note_messages') && Schema::hasColumn('note_messages', 'file_hash')) {
            Schema::table('note_messages', function (Blueprint $table) {
                $table->dropColumn('file_hash');
            });
        }
    }
};
