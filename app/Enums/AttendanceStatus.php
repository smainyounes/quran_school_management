<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case Absent = 'absent';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'حاضر',
            self::Late => 'متأخر',
            self::Absent => 'غائب',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Present => 'check',
            self::Late => 'clock',
            self::Absent => 'x',
        };
    }
}
