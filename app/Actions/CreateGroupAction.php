<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateGroupData;
use App\Services\GroupService;

class CreateGroupAction
{
    public function __construct(private GroupService $service) {}

    public function execute(CreateGroupData $data): mixed
    {
        $group = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($group)
            ->log('Group created');

        return ActionResponse::created('Group created successfully');
    }
}