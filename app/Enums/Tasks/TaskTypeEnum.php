<?php

namespace App\Enums\Tasks;

enum TaskTypeEnum: string
{
    case TASK = 'task';
    case BUG = 'bug';
    case STORY = 'story';
    case EPIC = 'epic';
}
