<?php

declare(strict_types=1);

namespace App\Filament\Resources\QuestionResource\Pages;

use App\Filament\Resources\QuestionOptionResource;
use App\Filament\Resources\QuestionResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Table;

class ManageQuestionOptions extends ManageRelatedRecords
{
    protected static string $resource = QuestionResource::class;

    protected static string $relationship = 'options';

    protected static ?string $relatedResource = QuestionOptionResource::class;

    public function table(Table $table): Table
    {
        return QuestionOptionResource::table($table);
    }
}
