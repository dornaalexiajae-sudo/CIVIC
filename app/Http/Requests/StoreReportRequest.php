<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/[\s\-()]/', '', (string) $this->phone) ?: null,
        ]);
    }
    public function authorize(): bool
    {
        return true; // public form; anonymous reports are allowed
    }

    public function rules(): array
{
    return [
        'category'         => ['required', Rule::in(array_keys(Report::CATEGORIES))],
        'latitude'         => ['required', 'numeric', 'between:' . config('panabo.bounds.min_lat') . ',' . config('panabo.bounds.max_lat')],
        'longitude'        => ['required', 'numeric', 'between:' . config('panabo.bounds.min_lng') . ',' . config('panabo.bounds.max_lng')],
        'barangay'         => ['nullable', 'string', Rule::in(array_filter((array) config('barangays'), 'is_string'))],
        'location_details' => ['nullable', 'string', 'max:255'],
        'landmark'         => ['nullable', 'string', 'max:150'],
        'asset_tag'        => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-_ ]+$/'],
        'description'      => ['required', 'string', 'min:10', 'max:2000'],
        'photo'            => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        'full_name'        => ['nullable', 'string', 'max:120'],
        'phone'            => ['nullable', 'regex:/^(\+?63|0)9\d{9}$/'],
    ];
}

    public function messages(): array
    {
        return [
            'photo.required'      => 'Please attach a photo of the hazard.',
            'photo.max'           => 'The photo must be 10 MB or smaller.',
            'photo.mimes'         => 'The photo must be a JPG, PNG, or WEBP image.',
            'description.min'     => 'Please describe the issue in at least 10 characters.',
            'phone.regex'         => 'Enter a valid Philippine mobile number, e.g. +63 912 345 6789.',
            'latitude.between'  => 'The pin must be inside Panabo City.',
            'longitude.between' => 'The pin must be inside Panabo City.',
            'barangay.in' => 'Choose a barangay from the list. Only Panabo City barangays are accepted.',
           
        ];
    }
}
