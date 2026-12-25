<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\Training;
use App\Support\MediaUrl;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(): View
    {
        $slides = HeroSlide::query()->published()->ordered()->get()
            ->map(fn (HeroSlide $slide): array => [
                'title' => $slide->title,
                'description' => $slide->description,
                'image_path' => $slide->image_path,
                'image_url' => MediaUrl::url($slide->image_path),
                'caption_title' => $slide->caption_title ?? '',
                'caption_sub' => $slide->caption_sub ?? '',
                'caption_badge' => $slide->caption_badge ?? '',
            ])
            ->all();

        $berita = Post::query()
            ->published()
            ->ofType(Post::TYPE_BERITA)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(2)
            ->get()
            ->map(fn (Post $post): array => $this->decoratePost($post))
            ->all();

        $pengumuman = Post::query()
            ->published()
            ->ofType(Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post): array => $this->decoratePost($post))
            ->all();

        $nearestTrainings = Training::query()
            ->nearest()
            ->take(3)
            ->get()
            ->map(fn (Training $training): array => $this->decorateTraining($training))
            ->all();

        return view('public.beranda', [
            'slides' => $slides,
            'director' => $this->director(),
            'berita' => $berita,
            'pengumuman' => $pengumuman,
            'nearestTrainings' => $nearestTrainings,
            'studyPrograms' => $this->studyPrograms(),
            'facilities' => $this->facilities(),
            'testimonials' => $this->testimonials(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', [
            'director' => $this->director(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function programStudi(): View
    {
        return view('public.program-studi', [
            'studyPrograms' => $this->studyPrograms(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => $this->facilities(),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function berita(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', 'semua'));

        $dbCategories = Post::query()
            ->published()
            ->ofType(Post::TYPE_BERITA)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $categories = array_values(array_unique(array_merge(['semua'], $dbCategories)));
        if (! in_array($kategori, $categories, true)) {
            $kategori = 'semua';
        }

        $posts = Post::query()
            ->published()
            ->ofType(Post::TYPE_BERITA)
            ->with('author')
            ->when($kategori !== 'semua', fn ($q) => $q->where('category', $kategori))
            ->when($query !== '', fn ($q) => $q->where(function ($sub) use ($query) {
                $sub->whereLike('title', '%'.$query.'%')
                    ->orWhereLike('excerpt', '%'.$query.'%')
                    ->orWhereLike('category', '%'.$query.'%');
            }))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Post $post): array => $this->decoratePost($post));

        $pengumuman = Post::query()
            ->published()
            ->ofType(Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post): array => $this->decoratePost($post))
            ->all();

        return view('public.berita.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeKategori' => $kategori,
            'query' => $query,
            'pengumuman' => $pengumuman,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->first();

        abort_if($post === null, 404);

        $post->increment('views');

        $related = Post::query()
            ->published()
            ->ofType($post->type)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $item): array => $this->decoratePost($item))
            ->all();

        return view('public.berita.show', [
            'post' => $this->decoratePost($post),
            'related' => $related,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function pelatihan(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $jenis = strtolower(trim((string) $request->query('jenis', 'semua')));
        $jenis = in_array($jenis, ['semua', Training::TYPE_PELATIHAN, Training::TYPE_SERTIFIKASI], true) ? $jenis : 'semua';
        $status = str_replace(' ', '-', strtolower(trim((string) $request->query('status', 'semua'))));
        $status = in_array($status, ['semua', 'akan-datang', 'berlangsung', 'selesai'], true) ? $status : 'semua';

        $trainings = Training::query()
            ->published()
            ->when($jenis !== 'semua', fn ($q) => $q->ofType($jenis))
            ->when($status !== 'semua', fn ($q) => $q->withStatus($status))
            ->when($query !== '', fn ($q) => $q->where(function ($sub) use ($query) {
                $sub->whereLike('title', '%'.$query.'%')
                    ->orWhereLike('slug', '%'.$query.'%')
                    ->orWhereLike('organizer', '%'.$query.'%')
                    ->orWhereLike('location', '%'.$query.'%');
            }))
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Training $training): array => $this->decorateTraining($training));

        return view('public.pelatihan.index', [
            'trainings' => $trainings,
            'totalCount' => $trainings->total(),
            'activeJenis' => $jenis,
            'activeStatus' => $status,
            'query' => $query,
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    public function pelatihanDetail(string $slug): View
    {
        $training = Training::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        abort_if($training === null, 404);

        return view('public.pelatihan.show', [
            'training' => $this->decorateTraining($training),
            'siteLinks' => $this->siteLinks(),
        ]);
    }

    /** @return array<string, mixed> */
    private function director(): array
    {
        $sambutan = Page::query()->published()->byKey(Page::KEY_SAMBUTAN)->first();
        $visiMisi = Page::query()->published()->byKey(Page::KEY_VISI_MISI)->first();

        $sambutanMeta = $sambutan?->meta ?? [];
        $visiMeta = $visiMisi?->meta ?? [];
        $portraitPath = $sambutanMeta['portrait_path'] ?? null;

        return [
            'name' => $sambutanMeta['name'] ?? 'Direktur Akademi Keperawatan Banua Sehat',
            'position' => $sambutanMeta['position'] ?? 'Akademi Keperawatan Banua Sehat',
            'period' => $sambutanMeta['period'] ?? '',
            'portrait_path' => $portraitPath,
            'portrait_url' => MediaUrl::url($portraitPath),
            'greeting' => $sambutan?->content ?? '',
            'vision' => $visiMeta['vision'] ?? ($visiMisi?->content ?? ''),
            'mission' => is_array($visiMeta['mission'] ?? null) ? $visiMeta['mission'] : [],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function studyPrograms(): array
    {
        return StudyProgram::query()->published()->ordered()->get()
            ->map(fn (StudyProgram $program): array => [
                'name' => $program->name,
                'slug' => $program->slug,
                'icon' => $program->icon ?: 'school',
                'badge' => $program->badge,
                'badge_style' => $program->badge_style ?: 'success',
                'description' => $program->description,
                'meta' => is_array($program->meta) ? $program->meta : [],
            ])
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function facilities(): array
    {
        return Facility::query()->published()->ordered()->get()
            ->map(fn (Facility $facility): array => [
                'name' => $facility->name,
                'slug' => $facility->slug,
                'description' => $facility->description,
                'image_path' => $facility->image_path,
                'image_url' => MediaUrl::url($facility->image_path),
                'icon' => $facility->icon ?: 'apartment',
                'featured' => $facility->featured,
            ])
            ->all();
    }

    /** @return array<int, array<string, string>> */
    private function testimonials(): array
    {
        return Testimonial::query()->published()->ordered()->get()
            ->map(fn (Testimonial $item): array => [
                'quote' => $item->quote,
                'name' => $item->name,
                'role' => $item->role,
            ])
            ->all();
    }

    /** @return array<int, array<string, string>> */
    private function siteLinks(): array
    {
        return SiteLink::query()->published()->ordered()->get()
            ->map(fn (SiteLink $link): array => [
                'label' => $link->label,
                'href' => $link->href,
            ])
            ->all();
    }

    /** @return array<string, mixed> */
    private function decoratePost(Post $post): array
    {
        $date = ($post->published_at ?? $post->created_at ?? now())->copy()->locale('id');
        $paragraphs = collect(preg_split('/\r?\n\s*\r?\n/', trim($post->body)))
            ->map(fn (string $p): string => trim($p))
            ->filter()
            ->values()
            ->all();

        return [
            'type' => $post->type,
            'category' => $post->category ?: 'Umum',
            'slug' => $post->slug,
            'title' => $post->title,
            'excerpt' => $post->excerpt ?: Str::limit(strip_tags($post->body), 140),
            'body' => $paragraphs,
            'author' => $post->author?->name ?? 'Humas Akper Banua Sehat',
            'views' => $post->views,
            'image_path' => $post->image_path,
            'image_url' => MediaUrl::url($post->image_path),
            'is_published' => $post->is_published,
            'date_formatted' => $date->translatedFormat('d F Y'),
            'date_short' => $date->translatedFormat('d M Y'),
            'url' => route('berita.show', $post->slug),
        ];
    }

    /** @return array<string, mixed> */
    private function decorateTraining(Training $training): array
    {
        $today = Carbon::today();
        $start = $training->start_date->copy()->startOfDay();
        $end = $training->end_date->copy()->startOfDay();
        $deadline = $training->registration_deadline->copy()->startOfDay();

        $status = $training->status;
        $statusKey = str_replace(' ', '-', $status);
        $registrationOpen = $training->registration_open;

        $badge = match (true) {
            $status === Training::STATUS_COMPLETED => ['label' => 'Selesai', 'style' => 'muted'],
            $status === Training::STATUS_ONGOING => ['label' => 'Sedang Berlangsung', 'style' => 'success'],
            ! $registrationOpen => ['label' => 'Pendaftaran Ditutup', 'style' => 'error'],
            default => ['label' => 'Pendaftaran Dibuka', 'style' => 'success'],
        };

        $startFormatted = $start->copy()->locale('id')->translatedFormat('d F Y');
        $endFormatted = $end->copy()->locale('id')->translatedFormat('d F Y');

        return [
            'title' => $training->title,
            'slug' => $training->slug,
            'code' => Str::upper($training->slug),
            'type' => $training->type,
            'type_label' => $training->type === Training::TYPE_SERTIFIKASI ? 'Sertifikasi' : 'Pelatihan',
            'description' => $training->description,
            'organizer' => $training->organizer,
            'location' => $training->location,
            'quota' => $training->quota,
            'fee' => $training->fee,
            'fee_formatted' => 'Rp '.number_format($training->fee, 0, ',', '.'),
            'certificate_name' => $training->certificate_name,
            'contact' => $training->contact,
            'image_path' => $training->image_path,
            'image_url' => MediaUrl::url($training->image_path),
            'is_published' => $training->is_published,
            'status' => $status,
            'status_key' => $statusKey,
            'registration_open' => $registrationOpen,
            'badge' => $badge,
            'start_date_formatted' => $startFormatted,
            'end_date_formatted' => $endFormatted,
            'date_range' => $start->isSameDay($end)
                ? $startFormatted
                : $start->copy()->locale('id')->translatedFormat('d').' – '.$endFormatted,
            'deadline_formatted' => $deadline->copy()->locale('id')->translatedFormat('d F Y'),
            'url' => route('pelatihan.show', $training->slug),
            'highlights' => [],
        ];
    }
}
