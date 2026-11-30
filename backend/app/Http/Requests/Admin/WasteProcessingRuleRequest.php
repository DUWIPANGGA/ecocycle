<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesJsonArrayFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteProcessingRuleRequest extends FormRequest
{
    use NormalizesJsonArrayFields;

    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeArrayField('instructions');
        $this->normalizeArrayField('warnings');
    }

    public function rules(): array
    {
        $rule = $this->route('waste_processing_rule');

        return [
            'waste_type_id' => ['required', 'integer', 'exists:waste_types,id'],
            'processing_method_id' => [
                'required',
                'integer',
                'exists:processing_methods,id',
                Rule::unique('waste_processing_rules', 'processing_method_id')
                    ->where(fn ($query) => $query->where('waste_type_id', $this->input('waste_type_id')))
                    ->ignore($rule?->id),
            ],
            'suitability' => ['required', 'numeric', 'min:0', 'max:100'],
            'instructions' => ['nullable', 'array'],
            'instructions.*' => ['string', 'max:1000'],
            'warnings' => ['nullable', 'array'],
            'warnings.*' => ['string', 'max:1000'],
        ];
    }
}
