<?php

namespace App\Http\Requests\Concerns;

trait NormalizesJsonArrayFields
{
    /**
     * Accept either a JSON string or newline separated text and turn it into an array.
     */
    protected function normalizeArrayField(string $field): void
    {
        if (! $this->has($field)) {
            return;
        }

        $value = $this->input($field);

        if (is_array($value)) {
            return;
        }

        if ($value === null || $value === '') {
            $this->merge([$field => []]);

            return;
        }

        $decoded = json_decode((string) $value, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $this->merge([$field => $decoded]);

            return;
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $value);
        $this->merge([$field => array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''))]);
    }

    protected function normalizeBooleanField(string $field): void
    {
        if ($this->has($field)) {
            $this->merge([$field => $this->boolean($field)]);
        }
    }
}
