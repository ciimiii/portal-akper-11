<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\Training;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\EditorialContentPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(20)->by($request->ip()),
        ]);

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, EditorialContentPolicy::class);
        Gate::policy(Training::class, EditorialContentPolicy::class);

        foreach ([Page::class, StudyProgram::class, Facility::class, HeroSlide::class, Testimonial::class, SiteLink::class] as $model) {
            Gate::policy($model, AdminOnlyPolicy::class);
        }
    }
}
