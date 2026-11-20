<?php

namespace App\Http\Requests\Admin;

use App\Rules\ReadableText;
use Illuminate\Foundation\Http\FormRequest;

class RejectReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // routes are behind role:admin or role:barangay
    }

    /** The reason is texted to the resident and shown on the tracker, so it must be real words. */
    public static function reasonRule(): ReadableText
    {
        return new ReadableText(2, 'Give the reason in a few words, for example "Outside Panabo City" or "Already reported".');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'rejection_reason' => ['required', 'string', 'min:3', 'max:255', self::reasonRule()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rejection_reason.required' => 'Give a reason so the resident knows why the report was not accepted.',
        ];
    }
}
