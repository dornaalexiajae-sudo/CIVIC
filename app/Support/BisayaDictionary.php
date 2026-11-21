<?php

namespace App\Support;

/**
 * Reads a report description written in Bisaya (Cebuano), Filipino or English and says what it is about.
 * The word lists live in config/bisaya.php.
 *
 * Used when a report is saved: an "Other" report that clearly describes one of the hazard categories is
 * filed under it, and words that mean someone is hurt or in danger raise the priority to urgent.
 */
class BisayaDictionary
{
    /**
     * @return array{category: string, urgent: bool, terms: array<string, string>}
     *                                                                             `terms` maps each Bisaya root found to its English meaning.
     */
    public static function understand(string $chosenCategory, string $description): array
    {
        $words = self::words($description);
        [$suggested, $terms] = self::readCategory($words);

        return [
            'category' => $chosenCategory === 'other' && $suggested !== null ? $suggested : $chosenCategory,
            'urgent' => self::signalsDanger($words),
            'terms' => $terms,
        ];
    }

    /**
     * Lower-case words without accents, so "Nabahaan!" is read as "nabahaan".
     *
     * @return list<string>
     */
    private static function words(string $text): array
    {
        $plain = strtr(mb_strtolower($text), ['ñ' => 'n', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
        preg_match_all('/\p{L}+/u', $plain, $matches);

        return $matches[0];
    }

    /**
     * Scores each category from the hazard words and returns the winner when it is clear.
     *
     * @param  list<string>  $words
     * @return array{0: ?string, 1: array<string, string>}
     */
    private static function readCategory(array $words): array
    {
        $lexicon = config('bisaya.lexicon');
        $scores = [];
        $terms = [];

        foreach ($words as $word) {
            foreach (self::candidateRoots($word) as $root) {
                if (! isset($lexicon[$root]) || isset($terms[$root])) {
                    continue;
                }
                [$meaning, $category, $weight] = $lexicon[$root];
                $terms[$root] = $meaning;
                if ($category !== null) {
                    $scores[$category] = ($scores[$category] ?? 0) + $weight;
                }
                break;
            }
        }

        arsort($scores);
        $best = array_key_first($scores);
        $runnerUp = array_values($scores)[1] ?? 0;

        if ($best === null || $scores[$best] < config('bisaya.min_score') || config('bisaya.margin') > $scores[$best] - $runnerUp) {
            return [null, $terms];
        }

        return [$best, $terms];
    }

    /**
     * @param  list<string>  $words
     */
    private static function signalsDanger(array $words): bool
    {
        $urgent = config('bisaya.urgent');
        $negators = config('bisaya.negators');

        foreach ($words as $index => $word) {
            if (! isset($urgent[$word])) {
                continue;
            }
            $before = array_slice($words, max(0, $index - 3), min(3, $index));
            if (array_intersect($before, $negators) === []) {
                return true;
            }
        }

        return false;
    }

    /**
     * The word itself, then what is left after dropping Cebuano prefixes and suffixes
     * ("nabahaan" -> "bahaan" -> "baha"), and the single half of a doubled word ("dalidali" -> "dali").
     *
     * @return list<string>
     */
    private static function candidateRoots(string $word): array
    {
        $candidates = [$word => true];

        for ($round = 0; $round < 2; $round++) {
            foreach (array_keys($candidates) as $candidate) {
                foreach (config('bisaya.prefixes') as $prefix) {
                    if (str_starts_with($candidate, $prefix) && strlen($candidate) - strlen($prefix) >= 3) {
                        $candidates[substr($candidate, strlen($prefix))] = true;
                    }
                }
                foreach (config('bisaya.suffixes') as $suffix) {
                    if (str_ends_with($candidate, $suffix) && strlen($candidate) - strlen($suffix) >= 3) {
                        $candidates[substr($candidate, 0, -strlen($suffix))] = true;
                    }
                }
            }
        }

        foreach (array_keys($candidates) as $candidate) {
            $length = strlen($candidate);
            if ($length >= 6 && $length % 2 === 0 && substr($candidate, 0, $length / 2) === substr($candidate, $length / 2)) {
                $candidates[substr($candidate, 0, $length / 2)] = true;
            }
        }

        return array_map('strval', array_keys($candidates));
    }
}
