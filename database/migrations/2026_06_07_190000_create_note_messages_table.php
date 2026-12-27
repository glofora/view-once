<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('note_id');
            $table->foreign('note_id')->references('id')->on('notes')->onDelete('cascade');
            $table->string('sender_id', 64);
            $table->longText('encrypted_content');
            $table->longText('encrypted_file_data')->nullable();
            $table->text('encrypted_file_name')->nullable();
            $table->string('encrypted_file_mime')->nullable();
            $table->timestamps();

            $table->index(['note_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_messages');
    }
};
