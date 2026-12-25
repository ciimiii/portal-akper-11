<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\PublicController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PublicController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('fasilitas');

Route::get('/berita', [PublicController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaDetail'])->name('berita.show');

Route::get('/pelatihan', [PublicController::class, 'pelatihan'])->name('pelatihan.index');
Route::get('/pelatihan/{slug}', [PublicController::class, 'pelatihanDetail'])->name('pelatihan.show');

Route::get('/login', [LoginController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware(['guest', 'throttle:login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Modul editorial: dapat diakses Admin & Editor
    Route::resource('pelatihan', TrainingController::class)
        ->parameters(['pelatihan' => 'training'])
        ->names('trainings')
        ->except(['show']);

    Route::prefix('konten/{type}')
        ->whereIn('type', [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN])
        ->name('posts.')
        ->group(function () {
            Route::get('/', [PostController::class, 'index'])->name('index');
            Route::get('/tambah', [PostController::class, 'create'])->name('create');
            Route::post('/', [PostController::class, 'store'])->name('store');
            Route::get('/{post}/ubah', [PostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [PostController::class, 'update'])->name('update');
            Route::delete('/{post}', [PostController::class, 'destroy'])->name('destroy');
        });

    // Modul khusus Admin: Editor ditolak 403
    Route::middleware('role:admin')->group(function () {
        Route::resource('hero-slider', HeroSlideController::class)
            ->parameters(['hero-slider' => 'heroSlide'])
            ->names('hero-slides')
            ->except(['show']);

        Route::get('/sambutan', [PageController::class, 'editSambutan'])->name('pages.sambutan.edit');
        Route::put('/sambutan', [PageController::class, 'updateSambutan'])->name('pages.sambutan.update');

        Route::get('/visi-misi', [PageController::class, 'editVisiMisi'])->name('pages.visi-misi.edit');
        Route::put('/visi-misi', [PageController::class, 'updateVisiMisi'])->name('pages.visi-misi.update');

        Route::resource('program-studi', StudyProgramController::class)
            ->parameters(['program-studi' => 'studyProgram'])
            ->names('study-programs')
            ->except(['show']);

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities')
            ->except(['show']);

        Route::resource('testimoni', TestimonialController::class)
            ->parameters(['testimoni' => 'testimonial'])
            ->names('testimonials')
            ->except(['show']);

        Route::resource('tautan', SiteLinkController::class)
            ->parameters(['tautan' => 'siteLink'])
            ->names('site-links')
            ->except(['show']);

        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except(['show']);
    });
});
