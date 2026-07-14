<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\Level;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\QuestionOption;
use App\Models\TeacherProfile;
use App\Policies\AttendancePolicy;
use App\Policies\CoursePolicy;
use App\Policies\ExamPolicy;
use App\Policies\ExamSectionPolicy;
use App\Policies\LessonPolicy;
use App\Policies\LevelPolicy;
use App\Policies\QuestionCategoryPolicy;
use App\Policies\QuestionOptionPolicy;
use App\Policies\QuestionPolicy;
use App\Policies\TeacherProfilePolicy;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(TeacherProfile::class, TeacherProfilePolicy::class);
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Level::class, LevelPolicy::class);
        Gate::policy(QuestionCategory::class, QuestionCategoryPolicy::class);
        Gate::policy(Question::class, QuestionPolicy::class);
        Gate::policy(QuestionOption::class, QuestionOptionPolicy::class);
        Gate::policy(Exam::class, ExamPolicy::class);
        Gate::policy(ExamSection::class, ExamSectionPolicy::class);
        Gate::policy(Lesson::class, LessonPolicy::class);
        Gate::policy(Attendance::class, AttendancePolicy::class);
    }
}
