<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateAttendanceData;
use App\Models\Attendance;
use App\Services\AttendanceService;

class UpdateAttendanceAction
{
    public function execute(Attendance $attendance, UpdateAttendanceData $data): mixed
    {
        $attendance = app(AttendanceService::class)->update($attendance, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($attendance)
            ->log('Attendance updated');

        return ActionResponse::success('Attendance updated successfully');
    }
}