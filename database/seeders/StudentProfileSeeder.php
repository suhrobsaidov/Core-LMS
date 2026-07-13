<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\StudentProfile;
use Illuminate\Database\Seeder;

class StudentProfileSeeder extends Seeder
{
    public function run(): void
    {
        StudentProfile::factory(50)->create();
    }
}