<?php

namespace App\Enums;

enum BusStatus: string
{
    case ACTIVE = 'active';
    case MAINTENANCE = 'maintenance';
    case IDLE = 'idle';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
