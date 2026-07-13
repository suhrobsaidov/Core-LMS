<?php

declare(strict_types=1);

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use App\Filament\Resources\LevelResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Table;

class ManageLevels extends ManageRelatedRecords
{
    protected static string $resource = CourseResource::class;

    protected static string $relationship = 'levels';

    protected static ?string $relatedResource = LevelResource::class;

    public function table(Table $table): Table
    {
        return LevelResource::table($table);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->url(static::getResource()::getUrl('create')),
            Actions\AssociateAction::make(),
        ];
    }
}