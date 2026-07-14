<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Attendance;
use App\Services\AttendanceService;

class DeleteAttendanceAction
{
    public function __construct(private AttendanceService $service) {}

    public function execute(Attendance $attendance): mixed
    {
        $this->service->delete($attendance);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($attendance)
            ->log('Attendance deleted');

        return ActionResponse::deleted('Attendance deleted successfully');
    }
}