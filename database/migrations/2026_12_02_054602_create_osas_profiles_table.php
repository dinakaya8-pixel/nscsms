<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('osas_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('About');
            $table->string('heading')->default('Who We Are');
            $table->text('description');
            $table->string('services_label')->default('Services Offered');
            $table->json('services')->nullable();
            $table->string('processes_label')->default('Basic Processes');
            $table->text('basic_processes')->nullable();
            $table->string('office_title')->default('OSAS Office');
            $table->string('location')->nullable();
            $table->string('office_hours')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('facebook_label')->nullable();
            $table->string('facebook_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('osas_profiles');
    }
};
