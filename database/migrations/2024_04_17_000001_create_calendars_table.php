<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('calendars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 20)->default('#3B82F6');
            $table->boolean('is_public')->default(false);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->string('calendar_type', 20)->default('personal'); // personal, department, project, system
            $table->string('sync_url')->nullable();
            $table->boolean('sync_enabled')->default(false);
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['created_by', 'is_public']);
            $table->index(['department_id', 'is_public']);
            $table->index('calendar_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('calendars');
    }
};
