<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTrainingRequest;
use App\Http\Requests\Admin\UpdateTrainingRequest;
use App\Models\Training;
use App\Support\MediaUrl;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Training::class);

        $search = trim((string) $request->query('q', ''));
        $type = strtolower(trim((string) $request->query('jenis', '')));
        $status = str_replace(' ', '-', strtolower(trim((string) $request->query('status', ''))));

        $trainings = Training::query()
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('title', '%'.$search.'%')
                    ->orWhereLike('slug', '%'.$search.'%')
                    ->orWhereLike('organizer', '%'.$search.'%')
                    ->orWhereLike('location', '%'.$search.'%');
            }))
            ->when(in_array($type, [Training::TYPE_PELATIHAN, Training::TYPE_SERTIFIKASI], true), fn ($query) => $query->ofType($type))
            ->when(in_array($status, ['akan-datang', 'berlangsung', 'selesai'], true), fn ($query) => $query->withStatus($status))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.trainings.index', [
            'trainings' => $trainings,
            'search' => $search,
            'type' => $type,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Training::class);

        return view('admin.trainings.create', [
            'training' => new Training([
                'type' => Training::TYPE_PELATIHAN,
                'quota' => 25,
                'fee' => 0,
                'is_published' => false,
            ]),
        ]);
    }

    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Training::class, $data['title']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaUrl::store($request->file('image'), 'trainings');
        }
        unset($data['image']);

        Training::query()->create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Pelatihan berhasil ditambahkan.');
    }

    public function edit(Training $training): View
    {
        $this->authorize('update', $training);

        return view('admin.trainings.edit', [
            'training' => $training,
        ]);
    }

    public function update(UpdateTrainingRequest $request, Training $training): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(Training::class, $data['title'], $training->id);

        if ($request->hasFile('image')) {
            MediaUrl::delete($training->image_path);
            $data['image_path'] = MediaUrl::store($request->file('image'), 'trainings');
        } elseif (! empty($data['remove_image'])) {
            MediaUrl::delete($training->image_path);
            $data['image_path'] = null;
        }

        unset($data['image'], $data['remove_image']);

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Pelatihan berhasil diperbarui.');
    }

    public function destroy(Training $training): RedirectResponse
    {
        $this->authorize('delete', $training);

        MediaUrl::delete($training->image_path);
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Pelatihan berhasil dihapus.');
    }
}
