<?php

declare(strict_types=1);

namespace App\Filament\Resources\TeacherProfileResource\Pages;

use App\Actions\CreateTeacherAction;
use App\DTOs\CreateTeacherData;
use App\Filament\Resources\TeacherProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateTeacherProfile extends CreateRecord
{
    protected static string $resource = TeacherProfileResource::class;

    public function __construct(private CreateTeacherAction $createAction) {}

    protected function handleRecordCreation(array $data): Model
    {
        $dto = CreateTeacherData::fromArray($data);
        $result = $this->createAction->execute($dto);
        
        return $result->resource;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
