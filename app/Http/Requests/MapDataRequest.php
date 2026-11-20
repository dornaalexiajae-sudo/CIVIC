<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Filters for the public map (GET /map/data). Every field is optional; an empty value means "all".
 */
class MapDataRequest extends FormRequest
{
    /** Barangay filter value for reports saved without a barangay. */
    public const NO_BARANGAY = '__none__';

    /** Public status groups: everything not yet fixed, or fixed. */
    public const STATUS_GROUPS = ['all', 'unrepaired', 'solved'];

    public function authorize(): bool
    {
        return true; // public map
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $barangays = array_values(array_filter((array) config('barangays', []), 'is_string'));

        return [
            'barangay' => ['nullable', 'string', 'max:100', Rule::in([...$barangays, self::NO_BARANGAY])],
            'category' => ['nullable', 'string', Rule::in(array_keys(Report::CATEGORIES))],
            'status' => ['nullable', 'string', Rule::in(self::STATUS_GROUPS)],
            'q' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array{barangay: ?string, category: ?string, status: string, q: string}
     */
    public function filters(): array
    {
        return [
            'barangay' => $this->validated('barangay') ?: null,
            'category' => $this->validated('category') ?: null,
            'status' => $this->validated('status') ?: 'all',
            'q' => trim((string) $this->validated('q')),
        ];
    }
}
