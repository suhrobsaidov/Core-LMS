<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateLevelData;
use App\Models\Level;
use App\Services\LevelService;

class UpdateLevelAction
{
    public function __construct(private LevelService $service) {}

    public function execute(Level $level, UpdateLevelData $data): mixed
    {
        $level = $this->service->update($level, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($level)
            ->log('Level updated');

        return ActionResponse::success('Level updated successfully');
    }
}