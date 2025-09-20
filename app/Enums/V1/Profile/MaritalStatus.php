<?php

namespace App\Enums\V1\Profile;

enum MaritalStatus: string
{
    case SINGLE   = 'single';
    case MARRIED = 'married';
    case DIVORCED = 'divorced';
    case WIDOWED = 'widowed';

    public function label(): string
    {
        return match ($this) {
            self::SINGLE   => __('user.single'),
            self::MARRIED => __('user.married'),
            self::DIVORCED => __('user.divorced'),
            self::WIDOWED => __('user.widowed'),
        };
    }
}