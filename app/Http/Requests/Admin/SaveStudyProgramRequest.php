<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $program = $this->route('studyProgram');

        return $program instanceof StudyProgram
            ? ($this->user()?->can('update', $program) ?? false)
            : ($this->user()?->can('create', StudyProgram::class) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $slug !== '' ? Str::slug($slug) : null,
            'sort_order' => $this->input('sort_order', 0) ?? 0,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $program = $this->route('studyProgram');
        $uniqueSlug = Rule::unique('study_programs', 'slug');
        if ($program instanceof StudyProgram) {
            $uniqueSlug->ignore($program->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $uniqueSlug],
            'icon' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:100'],
            'badge_style' => ['nullable', Rule::in(['success', 'tint'])],
            'description' => ['required', 'string'],
            'meta_text' => ['nullable', 'string'],
            'sort_order' => ['integer', 'min:0'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'slug.unique' => 'Slug program studi sudah digunakan.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }
}
