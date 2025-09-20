<?php

namespace App\Enums\V1\Profile;

enum Gender: string
{
    case MALE   = 'male';
    case FEMALE = 'female';

    public function label(): string
    {
        return match ($this) {
            self::MALE   => __('user.male'),
            self::FEMALE => __('user.female'),
        };
    }
}