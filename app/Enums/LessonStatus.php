<?php

declare(strict_types=1);

namespace App\Enums;

enum LessonStatus: string
{
    case Planned = 'planned';
    case Conducted = 'conducted';
    case Cancelled = 'cancelled';
}