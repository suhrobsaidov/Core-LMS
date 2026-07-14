<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateAttendanceData;
use App\Services\AttendanceService;

class CreateAttendanceAction
{
    public function __construct(private AttendanceService $service) {}

    public function execute(CreateAttendanceData $data): mixed
    {
        $attendance = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($attendance)
            ->log('Attendance created');

        return ActionResponse::created('Attendance created successfully');
    }
}