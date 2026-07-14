<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuestionBankTest extends TestCase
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

    public function test_admin_can_create_question_category(): void
    {
        $this->actingAs($this->adminUser());

        $category = app(\App\Services\QuestionCategoryService::class)->create(
            \App\DTOs\CreateQuestionCategoryData::fromArray([
                'name' => 'Listening',
                'code' => 'LISTENING',
                'description' => 'Listening comprehension questions',
                'status' => 'active',
            ])
        );

        $this->assertDatabaseHas('question_categories', [
            'code' => 'LISTENING',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_create_question_with_options(): void
    {
        $this->actingAs($this->adminUser());
        $category = QuestionCategory::factory()->createOne();

        $question = Question::create([
            'category_id' => $category->id,
            'title' => 'Sample question',
            'question_type' => 'multiple_choice',
            'difficulty' => 'easy',
            'points' => 2,
            'status' => 'active',
        ]);

        $question->options()->createMany([
            ['option_text' => 'Answer A', 'is_correct' => true, 'sort_order' => 0],
            ['option_text' => 'Answer B', 'is_correct' => false, 'sort_order' => 1],
        ]);

        $this->assertDatabaseCount('questions', 1);
        $this->assertDatabaseCount('question_options', 2);
        $this->assertEquals(2, $question->options()->count());
    }

    public function test_question_belongs_to_category(): void
    {
        $category = QuestionCategory::factory()->createOne();
        $question = Question::factory()->createOne([
            'category_id' => $category->id,
        ]);

        $this->assertEquals($category->id, $question->category->id);
    }

    public function test_option_belongs_to_question(): void
    {
        $option = QuestionOption::factory()->createOne();
        $this->assertEquals($option->question->id, $option->question_id);
    }

    public function test_admin_can_soft_delete_and_restore_question(): void
    {
        $this->actingAs($this->adminUser());
        $question = Question::factory()->createOne();

        $this->assertNull($question->deleted_at);

        $question->delete();
        $this->assertNotNull($question->fresh()->deleted_at);

        $question->restore();
        $this->assertNull($question->fresh()->deleted_at);
    }

    public function test_guest_is_redirected_to_filament_login(): void
    {
        $response = $this->get(route('filament.admin.resources.question-categories.index'));
        $response->assertRedirect(route('filament.admin.auth.login'));
    }
}