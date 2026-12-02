<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('group_type'); // 'team' (NSC Emergency Response Team) or 'office' (Disaster & Emergency Response Offices)
            $table->string('name'); // Person's name or Office/Agency name
            $table->string('role_or_note')->nullable(); // Optional designation or agency note
            $table->string('phone'); // Contact number
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};
