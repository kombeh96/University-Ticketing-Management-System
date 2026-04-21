<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Modules\Ticket\Models\Ticket;
use Modules\Department\Models\Department;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing tickets to use the new department-based format
        $tickets = Ticket::where('ticket_number', 'like', 'TKT-%')->get();
        
        foreach ($tickets as $ticket) {
            if ($ticket->department_id) {
                try {
                    $newNumber = Ticket::generateDepartmentTicketNumber($ticket->department_id);
                    $ticket->update(['ticket_number' => $newNumber]);
                } catch (\Exception $e) {
                    // If department not found, keep old number
                    continue;
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not easily reversible as we've changed the numbering system
        // In production, you might want to backup the old ticket numbers first
    }
};
