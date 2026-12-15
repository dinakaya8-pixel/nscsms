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
        Schema::create('health_protocols', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('icon')->default('shield');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('health_protocol_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('health_protocol_id')->constrained()->cascadeOnDelete();
            $table->text('detail');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['health_protocol_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_protocol_items');
        Schema::dropIfExists('health_protocols');
    }
};
