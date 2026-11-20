<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Scores a resident's photo for "made by AI" with Sightengine's genai model
 * (POST https://api.sightengine.com/1.0/check.json, models=genai -> {"type": {"ai_generated": 0..1}}).
 *
 * Settings: config('reports.ai_check'); keys: config('services.sightengine') from .env
 * (SIGHTENGINE_API_USER, SIGHTENGINE_API_SECRET). Never throws; the secret is never logged.
 *
 * Returns one of:
 *   ['status' => 'ok', 'score' => float]          the service answered
 *   ['status' => 'off', 'score' => null]          switched off, or no keys set
 *   ['status' => 'error', 'score' => null]        service down, rejected the keys, or answered nonsense
 */
class AiImageChecker
{
    public const ENDPOINT = 'https://api.sightengine.com/1.0/check.json';

    /**
     * @return array{status: 'ok'|'off'|'error', score: ?float}
     */
    public function check(UploadedFile $photo): array
    {
        if (! $this->isConfigured()) {
            return ['status' => 'off', 'score' => null];
        }

        try {
            $response = Http::timeout((int) config('reports.ai_check.timeout', 10))
                ->retry(2, 300, throw: false)
                ->attach('media', (string) file_get_contents($photo->getRealPath()), 'photo.'.($photo->extension() ?: 'jpg'))
                ->post(self::ENDPOINT, [
                    'models' => 'genai',
                    'api_user' => config('services.sightengine.api_user'),
                    'api_secret' => config('services.sightengine.api_secret'),
                ]);

            $score = $response->json('type.ai_generated');

            if ($response->failed() || $response->json('status') !== 'success' || ! is_numeric($score)) {
                Log::warning('AI photo check failed', ['http' => $response->status(), 'error' => $response->json('error.message')]);

                return ['status' => 'error', 'score' => null];
            }

            return ['status' => 'ok', 'score' => max(0.0, min(1.0, (float) $score))];
        } catch (Throwable $e) {
            Log::warning('AI photo check unreachable', ['error' => class_basename($e)]);

            return ['status' => 'error', 'score' => null];
        }
    }

    /** On, and both keys are set. */
    public function isConfigured(): bool
    {
        return (bool) config('reports.ai_check.enabled')
            && filled(config('services.sightengine.api_user'))
            && filled(config('services.sightengine.api_secret'));
    }

    /** Score high enough to refuse the photo. */
    public function shouldReject(float $score): bool
    {
        return $score > (float) config('reports.ai_check.reject_above', 0.85);
    }

    /** Score high enough to warn staff (but still accept the report). */
    public function shouldFlag(float $score): bool
    {
        return $score > (float) config('reports.ai_check.flag_above', 0.5);
    }
}
