<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Level;
use App\Services\LevelService;

class DeleteLevelAction
{
    public function __construct(private LevelService $service) {}

    public function execute(Level $level): mixed
    {
        $this->service->delete($level);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($level)
            ->log('Level deleted');

        return ActionResponse::deleted('Level deleted successfully');
    }
}