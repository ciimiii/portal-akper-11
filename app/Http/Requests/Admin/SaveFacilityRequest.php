<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $facility = $this->route('facility');

        return $facility instanceof Facility
            ? ($this->user()?->can('update', $facility) ?? false)
            : ($this->user()?->can('create', Facility::class) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $slug !== '' ? Str::slug($slug) : null,
            'sort_order' => $this->input('sort_order', 0) ?? 0,
            'featured' => $this->boolean('featured'),
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $facility = $this->route('facility');
        $uniqueSlug = Rule::unique('facilities', 'slug');
        if ($facility instanceof Facility) {
            $uniqueSlug->ignore($facility->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $uniqueSlug],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'slug.unique' => 'Slug fasilitas sudah digunakan.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
