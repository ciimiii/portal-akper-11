<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\Training;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'trainings' => Training::query()->count(),
            'berita' => Post::query()->ofType(Post::TYPE_BERITA)->count(),
            'pengumuman' => Post::query()->ofType(Post::TYPE_PENGUMUMAN)->count(),
        ];

        if (auth()->user()?->isAdmin()) {
            $counts += [
                'hero_slides' => HeroSlide::query()->count(),
                'study_programs' => StudyProgram::query()->count(),
                'facilities' => Facility::query()->count(),
                'testimonials' => Testimonial::query()->count(),
                'site_links' => SiteLink::query()->count(),
                'users' => User::query()->count(),
            ];
        }

        return view('admin.dashboard', [
            'counts' => $counts,
        ]);
    }
}
