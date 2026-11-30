<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesJsonArrayFields;
use Illuminate\Foundation\Http\FormRequest;

class ProcessingGuideRequest extends FormRequest
{
    use NormalizesJsonArrayFields;

    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeArrayField('steps');
        $this->normalizeArrayField('safety_notes');
        $this->normalizeBooleanField('is_published');
    }

    public function rules(): array
    {
        return [
            'processing_method_id' => ['required', 'integer', 'exists:processing_methods,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:3000'],
            'steps' => ['nullable', 'array'],
            'steps.*' => ['string', 'max:1000'],
            'estimated_duration' => ['nullable', 'string', 'max:120'],
            'safety_notes' => ['nullable', 'array'],
            'safety_notes.*' => ['string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
