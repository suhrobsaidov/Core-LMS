<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\TeacherProfile;
use App\Services\TeacherService;

class DeleteTeacherAction
{
    public function __construct(private TeacherService $service) {}

    public function execute(TeacherProfile $teacher): mixed
    {
        $this->service->delete($teacher);
        
        activity()
            ->causedBy(auth()->id())
            ->performedOn($teacher)
            ->log('Teacher deleted');

        return ActionResponse::deleted('Teacher deleted successfully');
    }
}