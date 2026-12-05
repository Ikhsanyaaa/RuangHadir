<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignUlid('shift_id')->constrained('shifts')->restrictOnDelete();
            $table->foreignUlid('work_location_id')->constrained('work_locations')->restrictOnDelete();
            $table->date('work_date');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('schedule_status')->default('scheduled');
            $table->foreignUlid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'work_date']);
            $table->index(['work_date', 'schedule_status']);
            $table->index(['start_at', 'end_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_schedules');
    }
};