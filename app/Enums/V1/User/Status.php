<?php

namespace App\Enums\V1\User;

enum Status: string
{
    case ACTIVE   = 'active';
    case INACTIVE = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE   => __('status.active'),
            self::INACTIVE => __('status.inactive'),
        };
    }
}