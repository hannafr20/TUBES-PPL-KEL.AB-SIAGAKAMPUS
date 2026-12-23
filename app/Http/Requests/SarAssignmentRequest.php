<?php

namespace App\Http\Requests;

use App\Models\SarAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SarAssignmentRequest extends FormRequest
{
    private const REQUIRED = 'required';

    private const NULLABLE = 'nullable';

    private const STRING = 'string';

    private const INTEGER = 'integer';

    private const MAX_TEXT = 'max:255';

    private const COL_DELETED_AT = 'deleted_at';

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
            'code' => [self::NULLABLE, self::STRING, 'max:20'],
            'title' => [self::REQUIRED, self::STRING, self::MAX_TEXT],
            'assignee_id' => [self::REQUIRED, self::INTEGER, Rule::exists('users', 'id')->whereNull(self::COL_DELETED_AT)],
            'flood_zone_id' => [self::NULLABLE, self::INTEGER, Rule::exists('flood_zones', 'id')->whereNull(self::COL_DELETED_AT)],
            'report_id' => [self::NULLABLE, self::INTEGER, Rule::exists('reports', 'id')->whereNull(self::COL_DELETED_AT)],
            'location_name' => [self::REQUIRED, self::STRING, self::MAX_TEXT],
            'priority' => [self::REQUIRED, Rule::in(SarAssignment::PRIORITIES)],
            'status' => [self::REQUIRED, Rule::in(SarAssignment::STATUSES)],
            'instructions' => [self::NULLABLE, self::STRING, 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul penugasan wajib diisi.',
            'assignee_id.required' => 'Akun petugas yang ditugaskan wajib dipilih.',
            'assignee_id.exists' => 'Akun petugas tidak ditemukan.',
            'location_name.required' => 'Lokasi penanggulangan bencana wajib diisi.',
            'priority.in' => 'Tingkat prioritas penugasan tidak valid.',
            'status.in' => 'Status penugasan tidak valid.',
        ];
    }
}
