<?php

namespace App\Http\Requests\Scan;

use Illuminate\Foundation\Http\FormRequest;

class StoreScanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxKb = (int) config('services.ecocycle.scan_max_kb', 5120);

        return [
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:'.$maxKb,
            ],
            'weight_kg' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Foto sampah wajib diunggah.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.mimetypes' => 'Tipe MIME gambar tidak didukung.',
            'image.max' => 'Ukuran gambar terlalu besar (maksimal '.((int) config('services.ecocycle.scan_max_kb', 5120) / 1024).' MB).',
        ];
    }
}
