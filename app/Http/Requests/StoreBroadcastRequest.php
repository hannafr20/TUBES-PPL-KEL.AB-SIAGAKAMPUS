<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBroadcastRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
            'target_roles' => ['required', 'array', 'min:1'],
            'target_roles.*' => ['string', 'exists:roles,name'],
            'is_pinned' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul broadcast wajib diisi.',
            'judul.max' => 'Judul broadcast maksimal 150 karakter.',
            'pesan.required' => 'Isi pesan broadcast wajib diisi.',
            'pesan.max' => 'Isi pesan broadcast maksimal 2000 karakter.',
            'target_roles.required' => 'Pilih minimal satu role penerima.',
            'target_roles.min' => 'Pilih minimal satu role penerima.',
            'target_roles.*.exists' => 'Role penerima tidak valid.',
        ];
    }
}
