<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Group;
use App\Services\GroupService;

class DeleteGroupAction
{
    public function __construct(private GroupService $service) {}

    public function execute(Group $group): mixed
    {
        $this->service->delete($group);

        if (auth()->check()) {
            activity()
                ->causedBy(auth()->id())
                ->performedOn($group)
                ->log('Group deleted');
        }

        return ActionResponse::deleted('Group deleted successfully');
    }
}