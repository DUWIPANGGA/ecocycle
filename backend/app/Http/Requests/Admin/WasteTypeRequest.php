<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        $wasteType = $this->route('waste_type');

        return [
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('waste_types', 'slug')->ignore($wasteType?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
