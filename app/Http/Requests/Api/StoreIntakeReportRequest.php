<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\StoreReportRequest;
use Illuminate\Support\Arr;

/**
 * Same fields and rules as the web form (StoreReportRequest), except photos arrive as R2 object keys
 * from GET /api/upload-url instead of files, plus the client-made idempotency key.
 */
class StoreIntakeReportRequest extends StoreReportRequest
{
    /** Shape of a key issued by GET /api/upload-url: incoming/YYYY-MM-DD/<ULID>.<ext>. */
    public const PHOTO_KEY_PATTERN = '#^incoming/\d{4}-\d{2}-\d{2}/[0-9A-HJKMNP-TV-Z]{26}\.(jpg|png|webp)$#';

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = Arr::except(parent::rules(), ['photo', 'photos', 'photos.*']);

        return $rules + [
            'idempotency_key' => ['required', 'uuid'],
            'photo_keys' => ['required', 'array', 'min:1', 'max:'.(self::MAX_EXTRA_PHOTOS + 1)],
            'photo_keys.*' => ['string', 'distinct', 'regex:'.self::PHOTO_KEY_PATTERN],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return parent::messages() + [
            'photo_keys.required' => 'Please attach a photo of the hazard.',
            'photo_keys.max' => 'You can add up to '.(self::MAX_EXTRA_PHOTOS + 1).' photos.',
            'photo_keys.*.regex' => 'One of the photos was not uploaded with a link from this service.',
        ];
    }
}
