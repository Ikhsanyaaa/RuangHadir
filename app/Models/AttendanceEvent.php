<?php

namespace App\Models;

use App\Enums\AttendanceEventType;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceEvent extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'attendance_id',
        'employee_id',
        'event_type',
        'event_at',
        'latitude',
        'longitude',
        'gps_accuracy',
        'distance_meters',
        'photo_path',
        'result',
        'failure_reason',
        'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'event_type' => AttendanceEventType::class,
            'event_at' => 'datetime',
        ];
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}