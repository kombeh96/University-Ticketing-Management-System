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
        Schema::create('service_level_agreements', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // SLA Policy Name
            $table->string('priority'); // low, medium, high, critical
            $table->integer('response_time_hours'); // Response time in hours
            $table->integer('resolution_time_hours'); // Resolution time in hours
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->json('escalation_rules')->nullable(); // Escalation configuration
            $table->timestamps();
            
            $table->index(['priority', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_level_agreements');
    }
};
