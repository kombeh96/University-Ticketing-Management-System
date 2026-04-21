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
        Schema::table('tickets', function (Blueprint $table) {
            // Only add columns that don't exist
            if (!Schema::hasColumn('tickets', 'sla_status')) {
                $table->string('sla_status')->default('on_track')->after('resolved_at');
            }
            if (!Schema::hasColumn('tickets', 'sla_escalation_level')) {
                $table->integer('sla_escalation_level')->default(0)->after('sla_status');
            }
            if (!Schema::hasColumn('tickets', 'sla_notes')) {
                $table->text('sla_notes')->nullable()->after('sla_escalation_level');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'sla_response_deadline',
                'sla_resolution_deadline', 
                'first_response_at',
                'resolved_at',
                'sla_status',
                'sla_escalation_level',
                'sla_notes'
            ]);
        });
    }
};
