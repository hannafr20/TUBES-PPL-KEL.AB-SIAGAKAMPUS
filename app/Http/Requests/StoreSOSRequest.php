<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSOSRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lokasi' => ['required', 'string', 'max:150'],
            'pesan' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 150 karakter.',
            'pesan.max' => 'Pesan tambahan maksimal 1000 karakter.',
            'latitude.between' => 'Koordinat lintang tidak valid.',
            'longitude.between' => 'Koordinat bujur tidak valid.',
        ];
    }
}
