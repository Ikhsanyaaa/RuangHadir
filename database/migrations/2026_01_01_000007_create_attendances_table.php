<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignUlid('schedule_id')->constrained('employee_schedules')->cascadeOnDelete();
            $table->date('work_date');

            $table->dateTime('check_in_at')->nullable();
            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->decimal('check_in_accuracy', 8, 2)->nullable();
            $table->decimal('check_in_distance_meters', 8, 2)->nullable();
            $table->string('check_in_photo_path')->nullable();

            $table->dateTime('check_out_at')->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->decimal('check_out_accuracy', 8, 2)->nullable();
            $table->decimal('check_out_distance_meters', 8, 2)->nullable();
            $table->string('check_out_photo_path')->nullable();

            $table->string('attendance_status')->default('present');
            $table->unsignedInteger('late_minutes')->default(0);
            $table->unsignedInteger('work_duration_minutes')->nullable();
            $table->string('review_status')->default('none');
            $table->text('notes')->nullable();
            $table->foreignUlid('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('corrected_at')->nullable();
            $table->timestamps();

            // One attendance record per schedule
            $table->unique('schedule_id');
            $table->index(['employee_id', 'work_date']);
            $table->index('attendance_status');
            $table->index('work_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};