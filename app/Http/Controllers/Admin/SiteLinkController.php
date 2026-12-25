<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SiteLink::class);

        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('label', '%'.$search.'%')
                    ->orWhereLike('href', '%'.$search.'%');
            }))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.site-links.create', [
            'link' => new SiteLink(['sort_order' => 0, 'is_published' => true]),
        ]);
    }

    public function store(SaveSiteLinkRequest $request): RedirectResponse
    {
        SiteLink::query()->create($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return view('admin.site-links.edit', [
            'link' => $siteLink,
        ]);
    }

    public function update(SaveSiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }
}
