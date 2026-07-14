<?php

declare(strict_types=1);

namespace App\Filament\Resources\QuestionCategoryResource\Pages;

use App\Filament\Resources\QuestionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewQuestionCategory extends ViewRecord
{
    protected static string $resource = QuestionCategoryResource::class;
}