<?php

namespace App\Enums\V1\Profile;

enum ScheduleType: string
{
    case FIXED   = 'fixed';
    case FLEXIBLE = 'flexible';
    case SHIFT = 'shift';

    public function label(): string
    {
        return match ($this) {
            self::FIXED   => __('user.fixed'),
            self::FLEXIBLE => __('user.flexible'),
            self::SHIFT => __('user.shift'),
        };
    }
}