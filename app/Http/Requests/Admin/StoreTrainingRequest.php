<?php

namespace App\Http\Requests\Admin;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Training::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $slug !== '' ? Str::slug($slug) : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('trainings', 'slug')],
            'type' => ['required', Rule::in([Training::TYPE_PELATIHAN, Training::TYPE_SERTIFIKASI])],
            'description' => ['required', 'string'],
            'organizer' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:start_date'],
            'quota' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'integer', 'min:0'],
            'certificate_name' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pelatihan wajib diisi.',
            'slug.unique' => 'Slug pelatihan sudah digunakan.',
            'type.required' => 'Jenis pelatihan wajib dipilih.',
            'type.in' => 'Jenis pelatihan harus pelatihan atau sertifikasi.',
            'description.required' => 'Deskripsi pelatihan wajib diisi.',
            'organizer.required' => 'Penyelenggara wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.before_or_equal' => 'Tanggal mulai tidak boleh setelah tanggal selesai.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'registration_deadline.required' => 'Batas pendaftaran wajib diisi.',
            'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh setelah tanggal mulai.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.min' => 'Kuota peserta minimal 1.',
            'fee.required' => 'Biaya pelatihan wajib diisi.',
            'fee.min' => 'Biaya pelatihan minimal 0.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
