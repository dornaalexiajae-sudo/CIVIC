<?php

namespace App\Rules;

use App\Services\PanaboLocationChecker;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Put this on the latitude field. It reads the longitude from the same request
 * and checks the pair with PanaboLocationChecker.
 */
class InsidePanabo implements DataAwareRule, ValidationRule
{
    protected array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $lng = $this->data['longitude'] ?? null;

        if (! is_numeric($value) || ! is_numeric($lng)) {
            $fail('Set the hazard location on the map.');

            return;
        }

        $result = app(PanaboLocationChecker::class)->check((float) $value, (float) $lng);

        if (! $result['inside']) {
            $fail($result['message']);
        }
    }
}
