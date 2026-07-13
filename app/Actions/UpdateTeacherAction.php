<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateTeacherData;
use App\Models\TeacherProfile;
use App\Services\TeacherService;

class UpdateTeacherAction
{
    public function __construct(private TeacherService $service) {}

    public function execute(TeacherProfile $teacher, UpdateTeacherData $data): mixed
    {
        $updated = $this->service->update($teacher, $data);
        
        activity()
            ->causedBy(auth()->user()?->id)
            ->performedOn($updated)
            ->log('Teacher updated');

        return ActionResponse::success('Teacher updated successfully');
    }
}