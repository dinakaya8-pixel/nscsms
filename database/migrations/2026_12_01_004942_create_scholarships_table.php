<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('section'); // e.g. 'ched' or 'government' (or custom group label)
            $table->string('title'); // e.g. "Tertiary Education Subsidy (TES)"
            $table->string('benefit_highlight')->nullable(); // e.g. "₱13,500 per semester, or ₱27,000 per school year."
            $table->text('description');
            $table->json('requirements')->nullable(); // Array of requirement bullet items
            $table->json('application_steps')->nullable(); // Array of numbered application steps
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
