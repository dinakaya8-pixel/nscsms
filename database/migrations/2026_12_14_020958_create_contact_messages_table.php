<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name');
            $table->string('email');
            $table->string('id_number', 100)->nullable();
            $table->string('year_level', 100)->nullable();
            $table->string('college', 100)->nullable();
            $table->string('course', 100)->nullable();
            $table->string('subject', 100);
            $table->text('message');
            $table->char('duplicate_hash', 64);
            $table->unsignedBigInteger('duplicate_window');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->unique(['duplicate_hash', 'duplicate_window'], 'contact_messages_duplicate_window_unique');
            $table->index(['email', 'created_at']);
            $table->index(['archived_at', 'read_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
