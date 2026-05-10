<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait HasCloudflareTurnstile
{
    protected function verifyTurnstile($token)
    {
        $secretKey = config('services.cloudflare.secret_key');
        
        if (!$secretKey) {
            return true;
        }

        // Bypass verification for Cloudflare testing keys
        if ($secretKey === '1x00000000000000000000000000000000AA') {
            return true;
        }

        if (!$token) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretKey,
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);

            return $response->json('success');
        } catch (\Exception $e) {
            // Log error if needed: \Log::error("Turnstile Error: " . $e->getMessage());
            // In case of API failure, we might want to allow login but maybe safer to fail
            return false; 
        }
    }
}
