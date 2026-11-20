<?php

namespace App\Http\Requests\Barangay;

use Illuminate\Foundation\Http\FormRequest;

/** A barangay official edits their barangay's public office details. */
class UpdateProfileRequest extends FormRequest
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
            'captain_name' => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_phone.regex' => 'Use digits only, e.g. 09171234567 or (084) 822-1234.',
        ];
    }
}
