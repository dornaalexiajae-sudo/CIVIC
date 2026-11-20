<?php

namespace App\Http\Requests\Admin;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * GET .../reports/{report}/dispatch-suggestion?unit=: which crew the visit date is for.
 */
class DispatchSuggestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // routes are behind role:admin or role:barangay (barangay scope checked in the controller)
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'unit' => ['required', Rule::in(Report::UNITS)],
        ];
    }
}
