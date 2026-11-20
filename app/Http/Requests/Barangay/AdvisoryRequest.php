<?php

namespace App\Http\Requests\Barangay;

use App\Models\BarangayAdvisory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/** A barangay official posts or edits an advisory for their own barangay. */
class AdvisoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route is behind role:barangay; the controller checks the advisory belongs to this barangay
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'body' => ['required', 'string', 'min:10', 'max:1500'],
            'severity' => ['required', Rule::in(array_keys(BarangayAdvisory::SEVERITIES))],
            'expires_on' => ['nullable', 'date', 'after_or_equal:today'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Give the advisory a short title.',
            'body.required' => 'Write what residents need to know.',
            'body.min' => 'Add a little more detail (at least 10 characters).',
            'expires_on.after_or_equal' => 'The end date cannot be in the past.',
        ];
    }

    /**
     * Columns to save. The date picker's day becomes the end of that day in Panabo time.
     *
     * @return array{title: string, body: string, severity: string, is_published: bool, expires_at: ?Carbon}
     */
    public function advisoryData(): array
    {
        $data = $this->validated();

        return [
            'title' => trim($data['title']),
            'body' => trim($data['body']),
            'severity' => $data['severity'],
            'is_published' => $this->boolean('is_published'),
            'expires_at' => filled($data['expires_on'] ?? null)
                ? Carbon::parse($data['expires_on'], 'Asia/Manila')->endOfDay()->utc()
                : null,
        ];
    }
}
