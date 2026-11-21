<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SmsService
{
    // Accepts 09XXXXXXXXX, +639XXXXXXXXX or 639XXXXXXXXX (spaces and dashes are ignored).
    public static function normalize(?string $raw): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $raw);

        if (preg_match('/^09\d{9}$/', $n)) {
            return '63'.substr($n, 1);
        }
        if (preg_match('/^639\d{9}$/', $n)) {
            return $n;
        }

        return null;
    }

    /** Hides the middle digits for logs, e.g. 639171234678 -> 6391*****678. */
    public static function mask(string $number): string
    {
        return strlen($number) <= 7 ? str_repeat('*', strlen($number)) : substr($number, 0, 4).str_repeat('*', strlen($number) - 7).substr($number, -3);
    }

    /**
     * Semaphore answers HTTP 200 even when it refuses a message: an invalid key or number comes
     * back as {"apikey": ["The selected apikey is invalid."]}. A sent message is a list of message objects.
     *
     * @param  mixed  $body  Decoded JSON response.
     */
    private static function providerRejected(mixed $body): bool
    {
        if (! is_array($body)) {
            return false;
        }

        foreach (['apikey', 'number', 'message', 'sendername', 'error', 'errors'] as $field) {
            if (array_key_exists($field, $body) && is_array($body[$field])) {
                return true;
            }
        }

        return false;
    }

    public function send(?string $phone, string $message): bool
    {
        $number = self::normalize($phone);
        if (! $number) {
            return false;
        }

        if (! config('services.sms.enabled')) {
            Log::info('SMS (disabled) to '.self::mask($number).": {$message}");

            return true;
        }

        try {
            $response = Http::asForm()->timeout(10)->post(config('services.sms.url'), array_filter([
                'apikey' => config('services.sms.key'),
                'number' => $number,
                'message' => $message,
                'sendername' => config('services.sms.sender'),
            ]));

            if ($response->failed() || self::providerRejected($response->json())) {
                Log::warning('SMS failed to '.self::mask($number), ['status' => $response->status(), 'body' => str_replace([$number, (string) config('services.sms.key')], [self::mask($number), '[key]'], Str::limit($response->body(), 300))]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('SMS error to '.self::mask($number).': '.$e->getMessage());

            return false;
        }
    }
}
