<?php

declare(strict_types=1);

namespace App\Enums;

enum ExamSectionType: string
{
    case Listening = 'listening';
    case Grammar = 'grammar';
    case Reading = 'reading';
    case Writing = 'writing';
}