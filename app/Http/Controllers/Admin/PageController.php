<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSambutanRequest;
use App\Http\Requests\Admin\UpdateVisiMisiRequest;
use App\Models\Page;
use App\Support\MediaUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function editSambutan(): View
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_SAMBUTAN],
            ['title' => 'Sambutan Direktur', 'content' => '', 'meta' => [], 'is_published' => true]
        );
        $this->authorize('update', $page);

        return view('admin.pages.sambutan', ['page' => $page]);
    }

    public function updateSambutan(UpdateSambutanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $page = Page::query()->firstOrNew(['key' => Page::KEY_SAMBUTAN]);
        $meta = $page->meta ?? [];

        if ($request->hasFile('image')) {
            MediaUrl::delete($meta['portrait_path'] ?? null);
            $meta['portrait_path'] = MediaUrl::store($request->file('image'), 'pages');
        }

        $meta['name'] = $data['name'];
        $meta['position'] = $data['position'];
        $meta['period'] = $data['period'] ?? null;

        $page->fill([
            'key' => Page::KEY_SAMBUTAN,
            'title' => $data['title'],
            'content' => $data['content'],
            'meta' => $meta,
            'is_published' => $data['is_published'],
        ])->save();

        return redirect()
            ->route('admin.pages.sambutan.edit')
            ->with('success', 'Sambutan direktur berhasil diperbarui.');
    }

    public function editVisiMisi(): View
    {
        $page = Page::query()->firstOrNew(
            ['key' => Page::KEY_VISI_MISI],
            ['title' => 'Visi & Misi', 'content' => '', 'meta' => ['vision' => '', 'mission' => []], 'is_published' => true]
        );
        $this->authorize('update', $page);

        return view('admin.pages.visi-misi', ['page' => $page]);
    }

    public function updateVisiMisi(UpdateVisiMisiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $page = Page::query()->firstOrNew(['key' => Page::KEY_VISI_MISI]);

        $missions = collect(preg_split('/\r\n|\r|\n/', $data['mission_text']))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $page->fill([
            'key' => Page::KEY_VISI_MISI,
            'title' => $data['title'],
            'content' => $data['vision'],
            'meta' => [
                'vision' => $data['vision'],
                'mission' => $missions,
            ],
            'is_published' => $data['is_published'],
        ])->save();

        return redirect()
            ->route('admin.pages.visi-misi.edit')
            ->with('success', 'Visi & Misi berhasil diperbarui.');
    }
}
