<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateGroupData;
use App\DTOs\UpdateGroupData;
use App\Enums\UserStatus;
use App\Models\Group;

class GroupService
{
    public function create(CreateGroupData $data): Group
    {
        return Group::create($data->toArray());
    }

    public function update(Group $group, UpdateGroupData $data): Group
    {
        $group->update($data->toArray());

        return $group->fresh();
    }

    public function delete(Group $group): void
    {
        $group->delete();
    }
}