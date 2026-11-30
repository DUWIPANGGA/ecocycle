<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesJsonArrayFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteCategoryRequest extends FormRequest
{
    use NormalizesJsonArrayFields;

    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeBooleanField('is_active');
    }

    public function rules(): array
    {
        $category = $this->route('waste_category');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('waste_categories', 'slug')->ignore($category?->id)],
            'type' => ['required', Rule::in(['wet', 'dry'])],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
