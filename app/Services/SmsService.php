<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function send(string $to, string $text): array
    {
        $apiKey    = config('services.vonage.key');
        $apiSecret = config('services.vonage.secret');
        $from      = config('services.vonage.sms_from');

        $response = Http::get('https://rest.nexmo.com/sms/json', [
            'api_key'    => $apiKey,
            'api_secret' => $apiSecret,
            'to'         => $to,
            'from'       => $from,
            'text'       => $text,
            'type'       => 'unicode',
        ]);

        $data = $response->json();
        Log::info('Vonage SMS response', $data);

        return $data;
    }
}
