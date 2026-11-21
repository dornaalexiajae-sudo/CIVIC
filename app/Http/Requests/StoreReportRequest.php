<?php

namespace App\Http\Requests;

use App\Models\Report;
use App\Rules\MeaningfulDescription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    /** Photos a resident may add besides the main one (4 photos in total). */
    public const MAX_EXTRA_PHOTOS = 3;

    public const OUTSIDE_MESSAGE = 'This location is outside Panabo City. Reports can only be filed inside Panabo City, so this report was not saved.';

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

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $bounds = config('panabo.bounds');

        return [
            'category' => ['required', Rule::in(array_keys(Report::CATEGORIES))],
            'latitude' => ['required', 'numeric', "between:{$bounds['min_lat']},{$bounds['max_lat']}"],
            'longitude' => ['required', 'numeric', "between:{$bounds['min_lng']},{$bounds['max_lng']}"],
            // Where the photo was taken (sent by the form when it knows); see PhotoLocationMatcher.
            'photo_latitude' => ['nullable', 'required_with:photo_longitude', 'numeric', 'between:-90,90'],
            'photo_longitude' => ['nullable', 'required_with:photo_latitude', 'numeric', 'between:-180,180'],
            'barangay' => ['required', 'string', Rule::in(config('barangays'))],
            'location_details' => ['nullable', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:150'],
            'asset_tag' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9][A-Za-z0-9\-_\/ ]{0,29}$/'],
            'description' => ['required', 'string', 'min:10', 'max:1000', new MeaningfulDescription],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            // Extra photos: up to MAX_EXTRA_PHOTOS more, same rules as the main one.
            'photos' => ['nullable', 'array', 'max:'.self::MAX_EXTRA_PHOTOS],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'full_name' => ['nullable', 'string', 'min:2', 'max:100', "regex:/^[\p{L}][\p{L}\p{M}\s.'-]*$/u"],
            'phone' => ['nullable', 'required_if_accepted:sms_updates', 'regex:/^(?:\+639|639|09)\d{9}$/'],
            'sms_updates' => ['nullable', 'boolean'],
            'urgent' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.required' => 'Please attach a photo of the hazard.',
            'photo.max' => 'The photo must be 10 MB or smaller.',
            'photo.mimes' => 'The photo must be a JPG, PNG, or WEBP image.',
            'photos.max' => 'You can add up to '.(self::MAX_EXTRA_PHOTOS + 1).' photos.',
            'photos.*.max' => 'Each photo must be 10 MB or smaller.',
            'photos.*.mimes' => 'Each photo must be a JPG, PNG, or WEBP image.',
            'photos.*.file' => 'One of the photos could not be uploaded. Please add it again.',
            'barangay.required' => 'Please pick your barangay from the list.',
            'barangay.in' => 'That is not a barangay of Panabo City. Pick one from the list.',
            'description.min' => 'Please describe the issue in at least 10 characters.',
            'latitude.between' => self::OUTSIDE_MESSAGE,
            'longitude.between' => self::OUTSIDE_MESSAGE,
            'phone.regex' => 'Enter a valid PH mobile number, e.g. 09XX XXX XXXX or +63 9XX XXX XXXX.',
            'phone.required_if_accepted' => 'Add your mobile number so we can text you updates, or untick the box.',
        ];
    }
}
