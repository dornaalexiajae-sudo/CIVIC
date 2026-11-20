<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Staff-written text (rejection reason, crew instructions) must be real words, not random letters.
 * Runs the same checks as MeaningfulDescription with staff wording and a smaller word minimum, because
 * a good reason can be short ("Outside Panabo City"). The admin reports page mirrors it in the browser.
 */
class ReadableText implements ValidationRule
{
    /** What staff see for each failed check (keys match MeaningfulDescription::MESSAGES). */
    public const MESSAGES = [
        'link' => 'Leave out links. Write it in words.',
        'rude' => 'Please keep it respectful. Residents and crews read this.',
        'test' => 'This looks like test text. Write the real reason or instruction.',
        'stretched' => 'Avoid repeating the same letter. Use normal words.',
        'symbols' => 'Use words, not mostly numbers or symbols.',
        'gibberish' => 'Some words are not readable. Use real English or Filipino words, not random letters.',
        'repeated' => 'Avoid repeating the same words.',
    ];

    /**
     * @param  int  $minWords  Words of 2+ letters required.
     * @param  string  $tooShortMessage  Shown when there are fewer words, with an example.
     */
    public function __construct(
        public int $minWords = 2,
        public string $tooShortMessage = 'Write at least two real words.',
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return; // the 'string' rule reports this
        }

        if ($message = $this->problem($value)) {
            $fail($message);
        }
    }

    /** Why the text is not readable, or null when it is fine. */
    public function problem(string $text): ?string
    {
        $code = MeaningfulDescription::problemCode($text, $this->minWords);

        return match ($code) {
            null => null,
            'too_few_words' => $this->tooShortMessage,
            default => self::MESSAGES[$code],
        };
    }

    /**
     * Limits, word lists and messages for the browser check on the admin reports page.
     *
     * @return array<string, mixed>
     */
    public function clientConfig(): array
    {
        return [
            ...MeaningfulDescription::clientConfig(),
            'minWords' => $this->minWords,
            'messages' => [...self::MESSAGES, 'too_few_words' => $this->tooShortMessage],
        ];
    }
}
