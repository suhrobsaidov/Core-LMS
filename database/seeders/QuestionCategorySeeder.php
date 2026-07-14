<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\QuestionCategory;
use Illuminate\Database\Seeder;

class QuestionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Listening',
                'code' => 'LISTENING',
                'description' => 'Listening comprehension questions',
                'status' => 'active',
            ],
            [
                'name' => 'Grammar',
                'code' => 'GRAMMAR',
                'description' => 'Grammar and language mechanics questions',
                'status' => 'active',
            ],
            [
                'name' => 'Reading',
                'code' => 'READING',
                'description' => 'Reading comprehension questions',
                'status' => 'active',
            ],
            [
                'name' => 'Writing',
                'code' => 'WRITING',
                'description' => 'Writing and composition questions',
                'status' => 'active',
            ],
        ];

        foreach ($categories as $category) {
            QuestionCategory::create($category);
        }
    }
}