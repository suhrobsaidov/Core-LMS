<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ExamSectionType;
use App\Enums\ExamStatus;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuestionCategory;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::where('code', 'IELTS')->first();

        if (! $course) {
            $course = Course::create([
                'code' => 'IELTS',
                'name' => 'IELTS Preparation',
                'description' => 'Focused preparation for IELTS Academic and General Training exams',
                'duration_weeks' => 12,
                'price' => 800,
                'status' => 'active',
            ]);
        }

        $level = Level::where('course_id', $course->id)->first();

        if (! $level) {
            $level = new Level([
                'code' => 'B2',
                'name' => 'Intermediate',
                'order' => 1,
                'status' => 'active',
            ]);
            $level->course()->associate($course);
            $level->save();
        }

        $exam = Exam::create([
            'title' => 'IELTS Full Mock Exam',
            'description' => 'A comprehensive IELTS mock exam covering all four skill areas: Listening, Grammar & Reading, and Writing.',
            'course_id' => $course->id,
            'level_id' => $level->id,
            'duration_minutes' => 150,
            'passing_score' => 60,
            'total_points' => 0,
            'randomize_questions' => false,
            'randomize_options' => false,
            'available_from' => now(),
            'available_until' => now()->addMonths(6),
            'status' => ExamStatus::Published,
        ]);

        $categories = QuestionCategory::all()->keyBy('code');

        $this->createSection($exam, ExamSectionType::Listening, 'Listening Comprehension', 1, 'LISTENING', $categories);
        $this->createSection($exam, ExamSectionType::Grammar, 'Grammar & Usage', 2, 'GRAMMAR', $categories);
        $this->createSection($exam, ExamSectionType::Reading, 'Reading Comprehension', 3, 'READING', $categories);
        $this->createSection($exam, ExamSectionType::Writing, 'Writing Task', 4, 'WRITING', $categories);

        $totalPoints = ExamSection::where('exam_id', $exam->id)
            ->with('questions')
            ->get()
            ->sum(fn ($section) => $section->questions->sum(fn ($q) => $q->pivot->points));

        $exam->update(['total_points' => $totalPoints]);
    }

    private function createSection(Exam $exam, ExamSectionType $type, string $title, int $order, string $categoryCode, $categories): void
    {
        $section = ExamSection::create([
            'exam_id' => $exam->id,
            'type' => $type,
            'title' => $title,
            'sort_order' => $order,
        ]);

        $category = $categories[$categoryCode] ?? null;
        if (! $category) {
            return;
        }

        $questions = Question::where('category_id', $category->id)->get();

        foreach ($questions as $index => $question) {
            $section->questions()->attach($question, [
                'sort_order' => $index + 1,
                'points' => $question->points,
            ]);
        }
    }
}