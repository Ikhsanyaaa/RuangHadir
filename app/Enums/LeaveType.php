<?php

namespace App\Enums;

enum LeaveType: string
{
    case Cuti = 'cuti';
    case Sakit = 'sakit';
    case Izin = 'izin';

    public function label(): string
    {
        return match ($this) {
            self::Cuti => 'Cuti',
            self::Sakit => 'Sakit',
            self::Izin => 'Izin',
        };
    }
}