<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateLevelData;
use App\Services\LevelService;

class CreateLevelAction
{
    public function __construct(private LevelService $service) {}

    public function execute(CreateLevelData $data): mixed
    {
        $level = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($level)
            ->log('Level created');

        return ActionResponse::created('Level created successfully');
    }
}