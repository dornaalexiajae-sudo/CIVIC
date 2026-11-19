<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NearbyReportsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public lookup used by the report form and the map
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $bounds = config('panabo.bounds');

        return [
            'latitude' => ['required', 'numeric', "between:{$bounds['min_lat']},{$bounds['max_lat']}"],
            'longitude' => ['required', 'numeric', "between:{$bounds['min_lng']},{$bounds['max_lng']}"],
        ];
    }
}
