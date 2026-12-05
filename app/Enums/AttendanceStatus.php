<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case Permission = 'permission';
    case Sick = 'sick';
    case Leave = 'leave';
    case Absent = 'absent';
    case Incomplete = 'incomplete';
    case PendingReview = 'pending_review';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Tepat Waktu',
            self::Late => 'Terlambat',
            self::Permission => 'Izin',
            self::Sick => 'Sakit',
            self::Leave => 'Cuti',
            self::Absent => 'Tidak Hadir',
            self::Incomplete => 'Belum Lengkap',
            self::PendingReview => 'Perlu Tinjauan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Present => 'badge-success',
            self::Late => 'badge-warning',
            self::Permission, self::Sick, self::Leave => 'badge-primary',
            self::Absent => 'badge-error',
            self::Incomplete, self::PendingReview => 'badge-neutral',
        };
    }
}