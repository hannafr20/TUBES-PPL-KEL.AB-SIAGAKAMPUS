<?php

namespace App\Http\Requests;

use App\Models\SOSAlert;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DispatchSOSRequest extends FormRequest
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
            'status' => ['required', Rule::in(SOSAlert::statusKeys())],
            'responder_name' => ['nullable', 'required_if:status,dispatched', 'string', 'max:120'],
            'dispatch_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'responder_name.required_if' => 'Nama tim/petugas wajib diisi saat menugaskan SOS.',
            'responder_name.max' => 'Nama tim/petugas maksimal 120 karakter.',
            'dispatch_note.max' => 'Catatan penanganan maksimal 1000 karakter.',
        ];
    }
}
