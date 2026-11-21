<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * The report description must read like a real report: real words (English or Filipino), no keyboard
 * mashing, no repeated filler, no profanity, no links, not a "test" post. The report form runs the same
 * checks in the browser from clientConfig(), so keep both in step by changing only the constants here.
 */
class MeaningfulDescription implements ValidationRule
{
    /** At least this many words of 2+ letters. */
    public const MIN_WORDS = 3;

    /** At least this share of the non-space characters must be letters. */
    public const MIN_LETTER_SHARE = 0.6;

    /** Reject when more than this share of the words look like gibberish or placeholders. */
    public const MAX_JUNK_SHARE = 0.3;

    /** With 4+ words, at least this share must be different words ("pothole pothole pothole" fails). */
    public const MIN_UNIQUE_SHARE = 0.5;

    /**
     * Profanity and insults (English and Filipino), matched as whole words, lower case. Words with an everyday
     * meaning a resident might need (hayop = animal, leche = milk) are deliberately left out.
     */
    public const BLOCKED_WORDS = [
        'fuck', 'fucking', 'fucker', 'motherfucker', 'shit', 'bullshit', 'bitch', 'asshole', 'bastard', 'pussy',
        'putangina', 'tangina', 'putragis', 'kingina', 'punyeta', 'pakyu', 'pakshet', 'gago', 'ulol', 'tarantado', 'kupal', 'bobo',
        'yawa', 'pisti', 'piste', // Bisaya
    ];

    /** Multi-word profanity, matched anywhere, lower case. */
    public const BLOCKED_PHRASES = ['putang ina', 'tang ina'];

    /** Test-post phrases, matched anywhere, lower case. */
    public const TEST_PHRASES = ['this is a test', 'test report', 'testing only', 'just testing', 'lorem ipsum'];

    /** What the resident sees for each problem (the report form shows the same text). */
    public const MESSAGES = [
        'link' => 'Please leave out links. Describe what you see at the spot.',
        'rude' => 'Please keep the description respectful. Describe the hazard without offensive words.',
        'test' => 'This looks like a test. Please describe a real hazard you can see.',
        'stretched' => 'Please avoid repeating the same letter. Use normal words.',
        'too_few_words' => 'Describe the problem in a few words, for example: "Streetlight is out near the school gate."',
        'symbols' => 'Please use words to describe the issue, not mostly numbers or symbols.',
        'gibberish' => 'Some of the words are not readable. Describe the hazard in plain English, Filipino or Bisaya.',
        'repeated' => 'Please avoid repeating the same words. Say what is damaged and where.',
    ];

    /** Words that only ever appear in fake or placeholder text. */
    public const PLACEHOLDER_WORDS = ['test', 'testing', 'asdf', 'asdfgh', 'qwerty', 'qwer', 'zxcv', 'lorem', 'ipsum', 'dolor', 'blah', 'blahblah', 'sample', 'dummy', 'xyz', 'abc', 'abcd', 'hjkl', 'jkl'];

    /**
     * Neighbouring keys that no real word contains: 4 on the home and bottom rows, 5 on the top row
     * ("property" has "erty"). Each is also checked backwards.
     */
    public const KEYBOARD_RUNS = [
        'qwert', 'werty', 'ertyu', 'rtyui', 'tyuio', 'yuiop',
        'asdf', 'sdfg', 'dfgh', 'fghj', 'ghjk', 'hjkl',
        'zxcv', 'xcvb', 'cvbn', 'vbnm',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return; // the 'string' rule reports this
        }

        if ($problem = self::problem($value)) {
            $fail($problem);
        }
    }

    /** Why the text is not a usable report description, or null when it is fine. */
    public static function problem(string $text): ?string
    {
        $code = self::problemCode($text);

        return $code === null ? null : self::MESSAGES[$code];
    }

    /**
     * Which check the text fails (a key of MESSAGES), or null when it reads as real words.
     * Shared with App\Rules\ReadableText, which uses staff wording and its own word minimum.
     */
    public static function problemCode(string $text, int $minWords = self::MIN_WORDS): ?string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        $lower = mb_strtolower($text);

        if ($text === '') {
            return null; // 'required' reports this
        }

        if (preg_match('~(https?://|www\.)~i', $text)) {
            return 'link';
        }

        foreach (self::BLOCKED_PHRASES as $phrase) {
            if (str_contains($lower, $phrase)) {
                return 'rude';
            }
        }

        preg_match_all('/\p{L}+/u', $lower, $matches);
        $allWords = $matches[0];

        foreach ($allWords as $word) {
            if (in_array($word, self::BLOCKED_WORDS, true)) {
                return 'rude';
            }
        }

        foreach (self::TEST_PHRASES as $phrase) {
            if (str_contains($lower, $phrase)) {
                return 'test';
            }
        }

        if (preg_match('/(\p{L})\1{3,}/u', $lower)) {
            return 'stretched';
        }

        $words = array_values(array_filter($allWords, fn (string $word) => mb_strlen($word) >= 2));
        if (count($words) < $minWords) {
            return 'too_few_words';
        }

        $nonSpace = preg_replace('/\s/u', '', $text) ?? '';
        $letters = preg_match_all('/\p{L}/u', $text);
        if ($letters / max(1, mb_strlen($nonSpace)) < self::MIN_LETTER_SHARE) {
            return 'symbols';
        }

        foreach ($words as $word) {
            if (self::isMashedWord(self::plain($word))) {
                return 'gibberish';
            }
        }

        $junk = count(array_filter($words, fn (string $word) => self::isJunkWord($word)));
        if ($junk / count($words) > self::MAX_JUNK_SHARE) {
            return 'gibberish';
        }

        if (count($words) >= 4 && count(array_unique($words)) / count($words) < self::MIN_UNIQUE_SHARE) {
            return 'repeated';
        }

        return null;
    }

    /** The word without accents, so "niño" is checked as "nino". */
    private static function plain(string $word): string
    {
        return strtr($word, ['ñ' => 'n', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
    }

    /** Keyboard mashing ("sdfghj", "xkcdqw") or placeholder words ("asdf", "lorem"). */
    private static function isJunkWord(string $word): bool
    {
        if (in_array($word, self::PLACEHOLDER_WORDS, true)) {
            return true;
        }

        $plain = self::plain($word);

        // Real English and Filipino words have vowels; mashing often does not.
        if (mb_strlen($plain) >= 5 && ! preg_match('/[aeiouy]/', $plain)) {
            return true;
        }

        // Six or more consonants in a row ("sdfghj") does not occur in either language.
        if (preg_match('/[bcdfghjklmnpqrstvwxz]{6,}/', $plain)) {
            return true;
        }

        return self::isMashedWord($plain);
    }

    /**
     * Mashing that still has vowels: a short chunk typed again and again ("asdasd", "lkjlkj"), one or two
     * letters only ("ababab"), or neighbouring keys on a keyboard row ("asdfgh", "hjkl", "zxcv", "qwert").
     * One such word is enough to reject the text, however many real words surround it.
     */
    private static function isMashedWord(string $plain): bool
    {
        if (mb_strlen($plain) >= 6 && preg_match('/^(\p{L}{2,4})+$/u', $plain)) {
            return true;
        }
        if (mb_strlen($plain) >= 5 && count(array_unique(mb_str_split($plain))) <= 2) {
            return true;
        }

        foreach (self::KEYBOARD_RUNS as $run) {
            if (str_contains($plain, $run) || str_contains($plain, strrev($run))) {
                return true;
            }
        }

        return false;
    }

    /**
     * The same limits and word lists for the report form's browser check.
     *
     * @return array<string, mixed>
     */
    public static function clientConfig(): array
    {
        return [
            'messages' => self::MESSAGES,
            'minWords' => self::MIN_WORDS,
            'minLetterShare' => self::MIN_LETTER_SHARE,
            'maxJunkShare' => self::MAX_JUNK_SHARE,
            'minUniqueShare' => self::MIN_UNIQUE_SHARE,
            'blockedWords' => self::BLOCKED_WORDS,
            'blockedPhrases' => self::BLOCKED_PHRASES,
            'testPhrases' => self::TEST_PHRASES,
            'placeholderWords' => self::PLACEHOLDER_WORDS,
            'keyboardRuns' => self::KEYBOARD_RUNS,
        ];
    }
}
