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
            if (!Schema::hasColumn('note_messages', 'deleted_at')) {
                $table->softDeletes();
            }
            if (!Schema::hasColumn('note_messages', 'reaction')) {
                $table->string('reaction', 32)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('note_messages', function (Blueprint $table) {
            if (Schema::hasColumn('note_messages', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
            if (Schema::hasColumn('note_messages', 'reaction')) {
                $table->dropColumn('reaction');
            }
        });
    }
};
