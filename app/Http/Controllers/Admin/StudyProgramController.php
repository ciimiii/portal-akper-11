<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveStudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', fn ($query) => $query->where(function ($sub) use ($search) {
                $sub->whereLike('name', '%'.$search.'%')
                    ->orWhereLike('slug', '%'.$search.'%')
                    ->orWhereLike('badge', '%'.$search.'%');
            }))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', [
            'program' => new StudyProgram([
                'badge_style' => 'success',
                'sort_order' => 0,
                'is_published' => true,
            ]),
        ]);
    }

    public function store(SaveStudyProgramRequest $request): RedirectResponse
    {
        $data = $this->preparePayload($request->validated());

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(SaveStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $this->preparePayload($request->validated(), $studyProgram->id);

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    /** @param array<string, mixed> $data */
    private function preparePayload(array $data, ?int $ignoreId = null): array
    {
        $data['slug'] = ! empty($data['slug'])
            ? $data['slug']
            : SlugGenerator::unique(StudyProgram::class, $data['name'], $ignoreId);

        $data['meta'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['meta_text'] ?? '')))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
        unset($data['meta_text']);

        return $data;
    }
}
