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
            $table->timestamp('auto_assigned_at')->nullable()->after('assigned_to');
            $table->string('routing_method')->nullable()->after('auto_assigned_at');
            $table->decimal('routing_confidence', 3, 2)->nullable()->after('routing_method');
            $table->json('routing_data')->nullable()->after('routing_confidence');
            $table->decimal('processing_time', 8, 2)->nullable()->after('routing_data');
            $table->boolean('priority_boost')->default(false)->after('processing_time');
            
            $table->index(['auto_assigned_at']);
            $table->index(['routing_method']);
            $table->index(['routing_confidence']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex(['auto_assigned_at']);
            $table->dropIndex(['routing_method']);
            $table->dropIndex(['routing_confidence']);
            
            $table->dropColumn([
                'auto_assigned_at',
                'routing_method', 
                'routing_confidence',
                'routing_data',
                'processing_time',
                'priority_boost'
            ]);
        });
    }
};
