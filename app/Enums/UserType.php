<?php

namespace App\Enums;

enum UserType: string
{
    case PARENT = 'parent';
    case DRIVER = 'driver';
    case STUDENT = 'student';
    case TEACHER = 'teacher';
    case STAFF = 'staff';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
