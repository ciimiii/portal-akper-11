<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveHeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\MediaUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $search = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('title', '%'.$search.'%')
                    ->orWhereLike('description', '%'.$search.'%')
                    ->orWhereLike('caption_title', '%'.$search.'%');
            }))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', [
            'slide' => new HeroSlide(['sort_order' => 0, 'is_published' => true]),
        ]);
    }

    public function store(SaveHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image_path'] = MediaUrl::store($request->file('image'), 'hero-slides');
        unset($data['image']);

        HeroSlide::query()->create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(SaveHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            MediaUrl::delete($heroSlide->image_path);
            $data['image_path'] = MediaUrl::store($request->file('image'), 'hero-slides');
        }
        unset($data['image']);

        $heroSlide->update($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);

        MediaUrl::delete($heroSlide->image_path);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero berhasil dihapus.');
    }
}
