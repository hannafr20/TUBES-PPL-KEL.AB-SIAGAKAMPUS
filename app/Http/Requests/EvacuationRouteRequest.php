<?php

namespace App\Http\Requests;

use App\Models\EvacuationRoute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvacuationRouteRequest extends FormRequest
{
    private const REQUIRED = 'required';

    private const STRING = 'string';

    private const NUMERIC = 'numeric';

    private const MAX_TEXT = 'max:255';

    private const LAT_RANGE = 'between:-90,90';

    private const LNG_RANGE = 'between:-180,180';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => [
                self::REQUIRED,
                self::STRING,
                self::MAX_TEXT,
                Rule::unique('evacuation_routes', 'name')
                    ->ignore($this->route('evacuationRoute'))
                    ->whereNull('deleted_at'),
            ],
            'origin_name' => [self::REQUIRED, self::STRING, self::MAX_TEXT],
            'origin_lat' => [self::REQUIRED, self::NUMERIC, self::LAT_RANGE],
            'origin_lng' => [self::REQUIRED, self::NUMERIC, self::LNG_RANGE],
            'destination_name' => [self::REQUIRED, self::STRING, self::MAX_TEXT],
            'destination_lat' => [self::REQUIRED, self::NUMERIC, self::LAT_RANGE],
            'destination_lng' => [self::REQUIRED, self::NUMERIC, self::LNG_RANGE],
            'status' => [self::REQUIRED, Rule::in(EvacuationRoute::STATUSES)],
            'notes' => ['nullable', self::STRING, 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama rute evakuasi wajib diisi.',
            'name.unique' => 'Nama rute evakuasi sudah digunakan.',
            'origin_name.required' => 'Nama titik asal wajib diisi.',
            'destination_name.required' => 'Nama titik kumpul tujuan wajib diisi.',
            'status.in' => 'Status rute evakuasi tidak valid.',
        ];
    }
}
