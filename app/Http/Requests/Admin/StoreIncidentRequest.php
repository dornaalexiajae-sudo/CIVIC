<?php

namespace App\Http\Requests\Admin;

use App\Models\Report;
use App\Rules\InsidePanabo;
use App\Rules\MeaningfulDescription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * "New Incident" modal: a report logged by staff (phone call, walk-in, spotted in the field).
 */
class StoreIncidentRequest extends FormRequest
{
    /** Own error bag so the modal only reopens for its own errors. */
    protected $errorBag = 'incident';

    public function authorize(): bool
    {
        return true; // route is behind role:admin
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(Report::CATEGORIES))],
            'barangay' => ['required', Rule::in(config('barangays'))],
            'location_details' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', new InsidePanabo],
            'longitude' => ['required', 'numeric'],
            'priority' => ['required', Rule::in(['normal', 'high', 'urgent'])],
            'description' => ['required', 'string', 'min:10', 'max:1000', new MeaningfulDescription],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'latitude.required' => 'Drop a pin on the map (or type the latitude and longitude).',
            'longitude.required' => 'Drop a pin on the map (or type the latitude and longitude).',
        ];
    }
}
