<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    private function adminUser(): User
    {
        /** @var User $user */
        $user = User::factory()->createOne();
        $user->assignRole('admin');

        return $user->fresh();
    }

    public function test_admin_can_create_exam(): void
    {
        $this->actingAs($this->adminUser());

        $exam = app(\App\Services\ExamService::class)->create(
            \App\DTOs\CreateExamData::fromArray([
                'title' => 'IELTS Mock Exam',
                'description' => 'Full IELTS mock test',
                'course_id' => \App\Models\Course::factory()->createOne()->id,
                'level_id' => \App\Models\Level::factory()->createOne([
                    'course_id' => \App\Models\Course::factory()->createOne()->id,
                ])->id,
                'duration_minutes' => 120,
                'passing_score' => 60,
                'total_points' => 100,
                'randomize_questions' => false,
                'randomize_options' => false,
                'available_from' => null,
                'available_until' => null,
                'status' => 'draft',
            ])
        );

        $this->assertDatabaseHas('exams', [
            'title' => 'IELTS Mock Exam',
            'status' => 'draft',
        ]);
    }

    public function test_exam_has_sections(): void
    {
        $exam = Exam::factory()
            ->has(ExamSection::factory()->count(3), 'sections')
            ->createOne();

        $this->assertCount(3, $exam->sections);
    }

    public function test_section_belongs_to_exam(): void
    {
        $exam = Exam::factory()->createOne();
        $section = ExamSection::factory()->createOne([
            'exam_id' => $exam->id,
        ]);

        $this->assertEquals($exam->id, $section->exam->id);
    }

    public function test_section_has_questions(): void
    {
        $section = ExamSection::factory()->createOne();
        $category = QuestionCategory::factory()->createOne();
        $question = Question::factory()->createOne([
            'category_id' => $category->id,
        ]);

        $section->questions()->attach($question, [
            'sort_order' => 1,
            'points' => 2,
        ]);

        $this->assertCount(1, $section->questions);
        $this->assertEquals(2, $section->questions->first()->pivot->points);
    }

    public function test_admin_can_soft_delete_and_restore_exam(): void
    {
        $this->actingAs($this->adminUser());
        $exam = Exam::factory()->createOne();

        $this->assertNull($exam->deleted_at);

        $exam->delete();
        $this->assertNotNull($exam->fresh()->deleted_at);

        $exam->restore();
        $this->assertNull($exam->fresh()->deleted_at);
    }

    public function test_guest_is_redirected_to_filament_login(): void
    {
        $response = $this->get(route('filament.admin.resources.exams.index'));
        $response->assertRedirect(route('filament.admin.auth.login'));
    }
}