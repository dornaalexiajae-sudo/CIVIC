<?php

namespace App\Http\Requests\Barangay;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A barangay official hands a report up to the City LGU: a reason, plus a note when "other". */
class EscalateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route is behind role:barangay
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'escalation_reason' => ['required', 'string', Rule::in(array_keys(Report::ESCALATION_REASONS))],
            'escalation_note' => [
                Rule::requiredIf(fn () => $this->input('escalation_reason') === 'other'),
                'nullable', 'string', 'max:500',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'escalation_reason.required' => 'Pick why this needs the City.',
            'escalation_note.required' => 'Explain in a few words why this needs the City.',
        ];
    }
}
