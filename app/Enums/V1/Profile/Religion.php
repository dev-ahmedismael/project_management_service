<?php
namespace App\Enums\V1\Profile;

enum Religion: string
{
    case MUSLIM   = 'muslim';
    case CHRISTIAN = 'christian';
    case JEW      = 'jew';
    case OTHER    = 'other';

    public function label(): string
    {
        return match ($this) {
            self::MUSLIM   => __('user.religion_muslim'),
            self::CHRISTIAN => __('user.religion_christian'),
            self::JEW      => __('user.religion_jew'),
            self::OTHER    => __('user.religion_other'),
        };
    }
}