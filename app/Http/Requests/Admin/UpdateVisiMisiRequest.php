<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVisiMisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', new Page(['key' => Page::KEY_VISI_MISI])) ?? false;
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
            'vision' => ['required', 'string'],
            'mission_text' => ['required', 'string'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul halaman wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'mission_text.required' => 'Daftar misi wajib diisi (minimal satu baris).',
        ];
    }
}
