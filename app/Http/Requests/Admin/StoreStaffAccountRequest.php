<?php

namespace App\Http\Requests\Admin;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * City admin creates or edits a staff account. A technician needs a crew (unit);
 * a barangay official needs a barangay. Password is required only when creating.
 */
class StoreStaffAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route is behind role:admin
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var User|null $account */
        $account = $this->route('account');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account?->id)],
            'phone' => ['nullable', 'string', 'regex:/^(\+?63|0)9\d{9}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'unit' => ['nullable', 'required_if:role,technician', Rule::in(Report::UNITS)],
            'barangay' => ['nullable', 'required_if:role,barangay', Rule::in(config('barangays'))],
            'password' => [$account ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Use a PH mobile number, e.g. 09171234567.',
            'unit.required_if' => 'Pick the crew this technician belongs to.',
            'barangay.required_if' => 'Pick the barangay this official handles.',
        ];
    }

    /**
     * Keeps only the field that matches the role (a technician has no barangay, and so on).
     *
     * @return array{name: string, email: string, phone: ?string, role: string, unit: ?string, barangay: ?string}
     */
    public function accountData(): array
    {
        $data = $this->validated();

        return [
            'name' => $data['name'],
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'unit' => $data['role'] === 'technician' ? $data['unit'] : null,
            'barangay' => $data['role'] === 'barangay' ? $data['barangay'] : null,
        ];
    }
}
