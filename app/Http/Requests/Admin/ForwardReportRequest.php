<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** City admin forwards a report to its barangay, with an optional note for the barangay official. */
class ForwardReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route is behind role:admin
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'forward_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
