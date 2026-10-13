<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rejects free-text location fields that name a place outside Panabo City
 * (for example "Alejal, Carmen, Davao del Norte").
 *
 * Add or remove names in config/panabo.php under 'outside_places' to tune it.
 */
class WithinPanabo implements ValidationRule
{
    /** Nearby cities and municipalities that are not Panabo City. */
    private const DEFAULT_OUTSIDE = [
        'carmen', 'tagum', 'santo tomas', 'sto. tomas', 'sto tomas',
        'braulio e. dujali', 'braulio dujali', 'new corella', 'asuncion',
        'kapalong', 'talaingod', 'san isidro', 'island garden city of samal',
        'samal', 'igacos', 'davao city', 'digos', 'mati', 'compostela',
        'maco', 'mabini', 'nabunturan', 'montevista', 'maragusan', 'mawab',
        'pantukan', 'monkayo', 'laak', 'lupon', 'banaybanay', 'baganga',
        'davao de oro', 'davao oriental', 'davao del sur', 'bukidnon', 'cebu',
        'manila', 'quezon city',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $text = mb_strtolower(trim((string) $value));

        if ($text === '') {
            return;
        }

        // If the person wrote "Panabo", trust it (e.g. "Carmen St., Panabo City").
        if (preg_match('/(?<![\p{L}\p{N}])panabo(?![\p{L}\p{N}])/u', $text)) {
            return;
        }

        $places = (array) config('panabo.outside_places', self::DEFAULT_OUTSIDE);

        foreach ($places as $place) {
            $place = mb_strtolower(trim((string) $place));
            if ($place === '') {
                continue;
            }

            $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($place, '/') . '(?![\p{L}\p{N}])/u';

            if (preg_match($pattern, $text)) {
                $fail('The :attribute mentions "' . ucwords($place) . '", which is outside Panabo City. Reports are only accepted inside Panabo City.');
                return;
            }
        }
    }
}