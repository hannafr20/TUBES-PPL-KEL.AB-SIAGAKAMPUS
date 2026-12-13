<?php

namespace App\Http\Requests;

use App\Models\ParkingZone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParkingZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses dibatasi oleh middleware role:admin pada route.
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('parking_zones', 'name')
                    ->ignore($this->route('zone'))
                    ->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'occupied' => ['required', 'integer', 'min:0', 'lte:capacity'],
            'status_condition' => ['required', Rule::in(ParkingZone::STATUSES)],
            'is_open' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama zona wajib diisi.',
            'name.unique' => 'Nama zona sudah dipakai.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'capacity.min' => 'Kapasitas minimal 1 slot.',
            'occupied.required' => 'Jumlah terisi wajib diisi.',
            'occupied.lte' => 'Jumlah terisi tidak boleh melebihi kapasitas.',
            'status_condition.required' => 'Status zona wajib dipilih.',
            'status_condition.in' => 'Status zona tidak valid.',
        ];
    }
}
