<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateTeacherData;
use App\Services\TeacherService;

class CreateTeacherAction
{
    public function __construct(private TeacherService $service) {}

    public function execute(CreateTeacherData $data): mixed
    {
        $teacher = $this->service->create($data);
        
        activity()
            ->causedBy(auth()->id())
            ->performedOn($teacher)
            ->log('Teacher created');

        return ActionResponse::created('Teacher created successfully');
    }
}