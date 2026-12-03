<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('slug')->unique(); // e.g. 'bsit', 'bsoa', 'bshm', 'bsed', 'beed', 'ptcp'
            $table->string('code'); // e.g. 'BSIT'
            $table->string('title'); // e.g. 'Bachelor of Science in Information Technology'
            $table->string('banner_subtitle')->nullable();
            $table->string('banner_image')->nullable();
            $table->text('overview');

            // Majors / Specializations callout + detailed sections
            $table->string('majors_callout_title')->nullable();
            $table->json('majors')->nullable(); // [{ "title": "...", "description": "...", "faqs": [{"question":"...","answer":"..."}] }]

            // Program Head & Contact card
            $table->string('head_name')->nullable();
            $table->string('head_role')->nullable();
            $table->string('head_photo')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_location')->nullable();

            // General Program Details accordions
            $table->json('program_faqs')->nullable(); // [{"question":"...","answer":"..."}]

            // Program Updates / News cards
            $table->json('updates')->nullable(); // [{"badge":"Event","title":"...","author":"...","date":"...","excerpt":"...","image":"..."}]

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_details');
    }
};
