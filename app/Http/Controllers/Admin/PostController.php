<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;
use App\Support\MediaUrl;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request, string $type): View
    {
        $this->authorize('viewAny', Post::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $posts = Post::query()
            ->ofType($type)
            ->with('author')
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('title', '%'.$search.'%')
                    ->orWhereLike('slug', '%'.$search.'%')
                    ->orWhereLike('category', '%'.$search.'%')
                    ->orWhereLike('excerpt', '%'.$search.'%');
            }))
            ->when($status === 'publik', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draf', fn ($query) => $query->where('is_published', false))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'type' => $type,
            'label' => $this->labelFor($type),
            'posts' => $posts,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(string $type): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'type' => $type,
            'label' => $this->labelFor($type),
            'post' => new Post([
                'type' => $type,
                'is_published' => false,
            ]),
        ]);
    }

    public function store(StorePostRequest $request, string $type): RedirectResponse
    {
        $data = $request->validated();
        $data['type'] = $type;
        $data['user_id'] = $request->user()->id;
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Post::class, $data['title']);

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaUrl::store($request->file('image'), 'posts');
        }
        unset($data['image']);

        Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', $this->labelFor($type).' berhasil ditambahkan.');
    }

    public function edit(string $type, Post $post): View
    {
        abort_if($post->type !== $type, 404);
        $this->authorize('update', $post);

        return view('admin.posts.edit', [
            'type' => $type,
            'label' => $this->labelFor($type),
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, string $type, Post $post): RedirectResponse
    {
        abort_if($post->type !== $type, 404);

        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Post::class, $data['title'], $post->id);

        if ($data['is_published'] && empty($data['published_at']) && $post->published_at === null) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            MediaUrl::delete($post->image_path);
            $data['image_path'] = MediaUrl::store($request->file('image'), 'posts');
        } elseif (! empty($data['remove_image'])) {
            MediaUrl::delete($post->image_path);
            $data['image_path'] = null;
        }

        unset($data['image'], $data['remove_image']);

        $post->update($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', $this->labelFor($type).' berhasil diperbarui.');
    }

    public function destroy(string $type, Post $post): RedirectResponse
    {
        abort_if($post->type !== $type, 404);
        $this->authorize('delete', $post);

        MediaUrl::delete($post->image_path);
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', $this->labelFor($type).' berhasil dihapus.');
    }

    private function labelFor(string $type): string
    {
        return $type === Post::TYPE_PENGUMUMAN ? 'Pengumuman' : 'Berita';
    }
}
