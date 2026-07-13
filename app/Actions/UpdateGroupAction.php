<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateGroupData;
use App\Models\Group;
use App\Services\GroupService;

class UpdateGroupAction
{
    public function __construct(private GroupService $service) {}

    public function execute(Group $group, UpdateGroupData $data): mixed
    {
        $updatedGroup = $this->service->update($group, $data);

        if (auth()->check()) {
            activity()
                ->causedBy(auth()->id())
                ->performedOn($updatedGroup)
                ->log('Group updated');
        }

        return ActionResponse::updated('Group updated successfully');
    }
}