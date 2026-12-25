<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSambutanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', new Page(['key' => Page::KEY_SAMBUTAN])) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul bagian wajib diisi.',
            'content.required' => 'Isi sambutan wajib diisi.',
            'name.required' => 'Nama direktur wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
        ];
    }
}
