<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    // Accepts 09XXXXXXXXX, +639XXXXXXXXX or 639XXXXXXXXX (spaces and dashes are ignored).
    public static function normalize(?string $raw): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $raw);

        if (preg_match('/^09\d{9}$/', $n)) return '63' . substr($n, 1);
        if (preg_match('/^639\d{9}$/', $n)) return $n;

        return null;
    }

    public function send(?string $phone, string $message): bool
    {
        $number = self::normalize($phone);
        if (! $number) return false;

        if (! config('services.sms.enabled')) {
            Log::info("SMS (disabled) to {$number}: {$message}");
            return true;
        }

        try {
            $response = Http::asForm()->timeout(10)->post(config('services.sms.url'), array_filter([
                'apikey'     => config('services.sms.key'),
                'number'     => $number,
                'message'    => $message,
                'sendername' => config('services.sms.sender'),
            ]));

            if ($response->failed()) {
                Log::warning('SMS failed', ['status' => $response->status(), 'body' => $response->body()]);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::warning('SMS error: ' . $e->getMessage());
            return false;
        }
    }
}