<?php

namespace App\Http\Requests;

use App\Models\FloodZone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FloodZoneRequest extends FormRequest
{
    private const REQUIRED = 'required';

    private const STRING = 'string';

    private const INTEGER = 'integer';

    private const NUMERIC = 'numeric';

    private const NULLABLE = 'nullable';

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
            'area_code' => [self::NULLABLE, self::STRING, 'max:20'],
            'name' => [
                self::REQUIRED,
                self::STRING,
                'max:255',
                Rule::unique('flood_zones', 'name')
                    ->ignore($this->route('zone'))
                    ->whereNull('deleted_at'),
            ],
            'risk_level' => [self::REQUIRED, Rule::in(FloodZone::RISK_LEVELS)],
            'status' => [self::REQUIRED, Rule::in(FloodZone::STATUSES)],
            'water_level_cm' => [self::REQUIRED, self::INTEGER, 'min:0', 'max:1000'],
            'latitude' => [self::REQUIRED, self::NUMERIC, 'between:-90,90'],
            'longitude' => [self::REQUIRED, self::NUMERIC, 'between:-180,180'],
            'radius_meters' => [self::REQUIRED, self::INTEGER, 'min:10', 'max:5000'],
            'description' => [self::NULLABLE, self::STRING, 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama zona banjir wajib diisi.',
            'name.unique' => 'Nama zona banjir sudah terdaftar.',
            'risk_level.in' => 'Tingkat risiko zona tidak valid.',
            'status.in' => 'Status zona tidak valid.',
            'water_level_cm.min' => 'Tinggi air tidak boleh bernilai negatif.',
            'latitude.between' => 'Koordinat lintang harus antara -90 dan 90.',
            'longitude.between' => 'Koordinat bujur harus antara -180 dan 180.',
            'radius_meters.min' => 'Radius terdampak minimal 10 meter.',
        ];
    }
}
