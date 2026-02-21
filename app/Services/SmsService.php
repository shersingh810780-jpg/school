<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public static function send($phone, $message)
    {
        // add country code
        if (!str_starts_with($phone, '91')) {
            $phone = '91' . preg_replace('/[^0-9]/', '', $phone);
        }

        // FORCE SSL OFF FOR LOCAL 🔥
        $response = Http::withoutVerifying()
            ->withHeaders([
                'authorization' => env('FAST2SMS_API_KEY'),
                'accept' => 'application/json',
                'cache-control' => 'no-cache',
            ])
            ->post('https://www.fast2sms.com/dev/bulkV2', [
                'route' => 'v3',
                'sender_id' => 'FSTSMS',
                'message' => $message,
                'language' => 'english',
                'flash' => 0,
                'numbers' => $phone,
            ]);

        Log::info('FAST2SMS RESPONSE', $response->json());

        return $response->json();
    }
}