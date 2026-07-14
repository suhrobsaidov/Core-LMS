<?php

declare(strict_types=1);

namespace App\Enums;

enum QuestionType: string
{
    case MultipleChoice = 'multiple_choice';
    case FillInBlank = 'fill_in_blank';
    case TrueFalse = 'true_false';
    case Writing = 'writing';
}