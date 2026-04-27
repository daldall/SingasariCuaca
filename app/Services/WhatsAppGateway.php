<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGateway
{
    public function sendMessage(string $phoneNumber, string $message): bool
    {
        $enabled = (bool) config('services.whatsapp_gateway.enabled', false);
        $baseUrl = (string) config('services.whatsapp_gateway.base_url', '');
        $token = (string) config('services.whatsapp_gateway.token', '');
        $sendPath = (string) config('services.whatsapp_gateway.send_path', '/send');

        if (!$enabled) {
            Log::info('WhatsApp gateway disabled; skipping send', [
                'to' => $phoneNumber,
                'message' => $message,
            ]);

            return true;
        }

        if ($baseUrl === '') {
            Log::warning('WHATSAPP_GATEWAY_BASE_URL is empty; cannot send message');

            return false;
        }

        $url = rtrim($baseUrl, '/') . '/' . ltrim($sendPath, '/');

        $request = Http::timeout(10)->retry(2, 250)->acceptJson();
        if ($token !== '') {
            $request = $request->withToken($token);
        }

        $response = $request->post($url, [
            'to' => $phoneNumber,
            'message' => $message,
        ]);

        if ($response->failed()) {
            Log::warning('WhatsApp gateway send failed', [
                'to' => $phoneNumber,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        return true;
    }
}
