<?php

namespace App\Http\Requests\Barangay;

use Illuminate\Foundation\Http\FormRequest;

/** A barangay official adds a staff-only note to a report in their barangay. */
class StoreReportNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route is behind role:barangay; the controller checks the report is in this barangay
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Write the note before saving.',
        ];
    }
}
