<?php

namespace App\Http\Requests\Admin;

use App\Models\Report;
use App\Rules\ReadableText;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DispatchReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // routes are behind role:admin or role:barangay (barangay scope checked in the controller)
    }

    /** Optional crew instructions: when given, they must be real words. */
    public static function noteRule(): ReadableText
    {
        return new ReadableText(2, 'Write the instructions in a few words, for example "Bring a ladder" or "Check the pole near the gate".');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'assigned_unit' => ['required', Rule::in(Report::UNITS)],
            'note' => ['nullable', 'string', 'max:500', self::noteRule()],
            'scheduled_for' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:+60 days'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scheduled_for.after_or_equal' => 'Pick today or a later day for the crew visit.',
            'scheduled_for.before_or_equal' => 'Schedule the visit within the next 60 days.',
        ];
    }
}
