<?php

namespace App\Http\Requests\Admin;

use App\Models\Training;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Training|null $training */
        $training = $this->route('training');

        return $training !== null && ($this->user()?->can('update', $training) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $slug !== '' ? Str::slug($slug) : null,
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Training $training */
        $training = $this->route('training');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('trainings', 'slug')->ignore($training->id)],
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
            'remove_image' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return (new StoreTrainingRequest)->messages();
    }
}
