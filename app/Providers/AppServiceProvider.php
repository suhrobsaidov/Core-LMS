<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\TeacherProfile;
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
    }
}
