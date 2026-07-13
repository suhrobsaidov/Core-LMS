<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TeacherProfile;
use Illuminate\Database\Seeder;

class TeacherProfileSeeder extends Seeder
{
    public function run(): void
    {
        TeacherProfile::factory(20)->create();
    }
}