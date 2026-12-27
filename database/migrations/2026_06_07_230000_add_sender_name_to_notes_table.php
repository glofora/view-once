<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('notes', 'sender_name')) {
            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->string('sender_name', 100)->nullable()->after('url_token');
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('sender_name');
        });
    }
};
