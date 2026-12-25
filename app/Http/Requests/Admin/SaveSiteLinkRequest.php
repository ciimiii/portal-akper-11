<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

class SaveSiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $siteLink = $this->route('siteLink');

        return $siteLink instanceof SiteLink
            ? ($this->user()?->can('update', $siteLink) ?? false)
            : ($this->user()?->can('create', SiteLink::class) ?? false);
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
        return [
            'label' => ['required', 'string', 'max:255'],
            'href' => ['required', 'string', 'max:500'],
            'sort_order' => ['integer', 'min:0'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'label.required' => 'Label tautan wajib diisi.',
            'href.required' => 'URL tautan wajib diisi.',
        ];
    }
}
