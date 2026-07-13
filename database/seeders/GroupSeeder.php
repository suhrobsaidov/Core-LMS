<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Group;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = TeacherProfile::limit(5)->get();
        $students = StudentProfile::limit(20)->get();

        Group::factory()
            ->count(5)
            ->create()
            ->each(function (Group $group) use ($teachers) {
                $group->teacherProfile()->associate(
                    $teachers->random()
                );
                $group->save();
            });

        Group::all()->each(function (Group $group) use ($students) {
            $group->students()->attach(
                $students->random(rand(3, 8))->pluck('id')->toArray(),
                [
                    'joined_at' => now(),
                    'status' => 'active',
                ]
            );
        });
    }
}