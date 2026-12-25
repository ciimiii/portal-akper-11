<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;

class SaveHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slide = $this->route('heroSlide');

        return $slide instanceof HeroSlide
            ? ($this->user()?->can('update', $slide) ?? false)
            : ($this->user()?->can('create', HeroSlide::class) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sort_order' => $this->input('sort_order', 0) ?? 0,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $isUpdate = $this->route('heroSlide') instanceof HeroSlide;

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'caption_title' => ['nullable', 'string', 'max:255'],
            'caption_sub' => ['nullable', 'string', 'max:255'],
            'caption_badge' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['integer', 'min:0'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul slide wajib diisi.',
            'description.required' => 'Deskripsi slide wajib diisi.',
            'image.required' => 'Gambar slide wajib diunggah.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
