<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UploadUrlRequest extends FormRequest
{
    /** Largest photo a device may upload; the worker enforces it again on the stored object. */
    public const MAX_BYTES = 10 * 1024 * 1024;

    public const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function authorize(): bool
    {
        return true; // public, like the web form; throttled in routes/api.php
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'content_type' => ['required', 'string', 'in:'.implode(',', array_keys(self::TYPES))],
            'size' => ['required', 'integer', 'min:1', 'max:'.self::MAX_BYTES],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'content_type.in' => 'The photo must be a JPG, PNG, or WEBP image.',
            'size.max' => 'The photo must be 10 MB or smaller.',
        ];
    }
}
