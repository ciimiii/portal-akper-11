<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveFacilityRequest;
use App\Models\Facility;
use App\Support\MediaUrl;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('name', '%'.$search.'%')
                    ->orWhereLike('slug', '%'.$search.'%')
                    ->orWhereLike('description', '%'.$search.'%');
            }))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.create', [
            'facility' => new Facility(['sort_order' => 0, 'is_published' => true]),
        ]);
    }

    public function store(SaveFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Facility::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaUrl::store($request->file('image'), 'facilities');
        }
        unset($data['image'], $data['remove_image']);

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(SaveFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Facility::class, $data['name'], $facility->id);

        if ($request->hasFile('image')) {
            MediaUrl::delete($facility->image_path);
            $data['image_path'] = MediaUrl::store($request->file('image'), 'facilities');
        } elseif (! empty($data['remove_image'])) {
            MediaUrl::delete($facility->image_path);
            $data['image_path'] = null;
        }
        unset($data['image'], $data['remove_image']);

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);

        MediaUrl::delete($facility->image_path);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}
