<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_calendar_events', function (Blueprint $table) {
            $table->id();
            $table->string('academic_term'); // e.g., "1st Semester SY 2026–2027"
            $table->string('title'); // e.g., "Start of Classes" or "Midterm Examinations"
            $table->string('category')->default('Academic'); // e.g., Enrollment, Classes, Exams, Holiday, Event
            $table->date('start_date');
            $table->date('end_date')->nullable(); // Optional for multi-day ranges
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_calendar_events');
    }
};
