<?php

namespace App\Models;

use App\Enums\ScheduleStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EmployeeSchedule extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'employee_id',
        'shift_id',
        'work_location_id',
        'work_date',
        'start_at',
        'end_at',
        'schedule_status',
        'assigned_by',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'schedule_status' => ScheduleStatus::class,
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function workLocation(): BelongsTo
    {
        return $this->belongsTo(WorkLocation::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class, 'schedule_id');
    }
}