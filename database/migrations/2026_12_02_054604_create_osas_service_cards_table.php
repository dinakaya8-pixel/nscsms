<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('osas_service_cards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('summary');
            $table->string('icon')->default('users');
            $table->boolean('show_in_overview')->default(true);
            $table->boolean('show_in_details')->default(true);
            $table->text('detail_description')->nullable();
            $table->string('location_note')->nullable();
            $table->string('schedule_note')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('items_heading')->nullable();
            $table->json('items_list')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('osas_service_cards');
    }
};
