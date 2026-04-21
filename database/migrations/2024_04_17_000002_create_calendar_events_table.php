<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_id')->constrained('calendars')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->boolean('all_day')->default(false);
            $table->string('location')->nullable();
            $table->string('event_type', 20)->default('meeting'); // meeting, deadline, reminder, maintenance, training, other
            $table->string('priority', 10)->default('medium'); // low, medium, high, critical
            $table->string('status', 20)->default('scheduled'); // scheduled, in_progress, completed, cancelled
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->onDelete('set null');
            $table->json('reminder_minutes')->nullable(); // Array of minutes before event to remind
            $table->string('recurrence_rule')->nullable(); // RRULE format for recurring events
            $table->boolean('is_recurring')->default(false);
            $table->string('external_event_id')->nullable(); // For external calendar sync
            $table->string('sync_status', 20)->default('pending'); // pending, synced, error, deleted
            $table->timestamps();
            $table->softDeletes();

            $table->index(['calendar_id', 'start_date']);
            $table->index(['assigned_to', 'start_date']);
            $table->index(['ticket_id']);
            $table->index(['event_type']);
            $table->index(['priority']);
            $table->index(['status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('calendar_events');
    }
};
