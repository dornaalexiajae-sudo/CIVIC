<?php

namespace App\Console\Commands;

use App\Services\SmsService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Sends one test text so you can confirm the SMS provider settings (SMS_ENABLED, SMS_API_KEY,
 * SMS_SENDER) before relying on "Text me when the status changes".
 */
#[Signature('sms:test {phone : PH mobile number, e.g. 09171234567}')]
#[Description('Send a test SMS to check the SMS provider settings')]
class SendTestSms extends Command
{
    public function handle(SmsService $sms): int
    {
        $phone = (string) $this->argument('phone');

        if (SmsService::normalize($phone) === null) {
            $this->error('Enter a PH mobile number like 09171234567 or +639171234567.');

            return self::FAILURE;
        }

        if (! config('services.sms.enabled')) {
            $this->warn('SMS_ENABLED is false, so texts are only written to the log, not sent.');
            $this->line('Set SMS_ENABLED=true, SMS_API_KEY and SMS_SENDER in .env, then run `php artisan config:clear`.');

            return self::FAILURE;
        }

        if (blank(config('services.sms.key'))) {
            $this->error('SMS_API_KEY is empty. Add your SMS provider API key to .env.');

            return self::FAILURE;
        }

        if (! $sms->send($phone, 'CivicPatrol: test message. SMS updates are working.')) {
            $this->error('The SMS provider did not accept the message. Check storage/logs/laravel.log for the reason.');

            return self::FAILURE;
        }

        $this->info('Test SMS sent to '.SmsService::mask((string) SmsService::normalize($phone)).'.');

        return self::SUCCESS;
    }
}
