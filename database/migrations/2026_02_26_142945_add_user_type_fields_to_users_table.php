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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['student', 'staff', 'faculty', 'director', 'admin', 'super_admin'])->default('staff')->after('email');
            $table->string('student_id')->nullable()->after('user_type');
            $table->string('employee_id')->nullable()->after('student_id');
            $table->string('department')->nullable()->after('employee_id');
            $table->string('position')->nullable()->after('department');
            $table->date('hire_date')->nullable()->after('position');
            $table->enum('employment_status', ['active', 'inactive', 'terminated', 'retired'])->default('active')->after('hire_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['user_type', 'student_id', 'employee_id', 'department', 'position', 'hire_date', 'employment_status']);
        });
    }
};
