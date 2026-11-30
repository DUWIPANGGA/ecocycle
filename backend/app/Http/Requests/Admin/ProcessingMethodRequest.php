<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessingMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        $method = $this->route('processing_method');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('processing_methods', 'slug')->ignore($method?->id)],
            'type' => ['required', Rule::in(['fertilizer', 'animal_feed', 'recycling', 'other'])],
            'description' => ['required', 'string', 'max:3000'],
            'safety_information' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
