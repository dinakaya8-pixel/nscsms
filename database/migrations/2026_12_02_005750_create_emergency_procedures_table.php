<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_procedures', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // e.g., "Fire", "Medical Emergency", "Severe Weather", "Earthquake"
            $table->string('subtitle')->nullable(); // Optional subtitle (e.g., "Suspicious person, package, activity, or bomb threat")
            $table->string('icon')->default('alert'); // fire, medical, weather, earthquake, alert, shield
            $table->json('steps'); // Array of numbered steps (supports sub-bullets via "-" prefix)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_procedures');
    }
};
