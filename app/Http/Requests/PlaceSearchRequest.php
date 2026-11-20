<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Place typed in the public map's search bar (GET /map/search-place?q=).
 */
class PlaceSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public map
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }
}
