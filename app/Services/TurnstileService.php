<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class TurnstileService
{
    private const SITEVERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * @return array{success: bool, message: ?string}
     */
    public function verify(?string $token, ?string $remoteIp = null): array
    {
        if ($token === null || trim($token) === '') {
            return [
                'success' => false,
                'message' => 'Silakan selesaikan verifikasi keamanan terlebih dahulu.',
            ];
        }

        $secretKey = config('services.turnstile.secret_key');

        if (! is_string($secretKey) || trim($secretKey) === '') {
            return [
                'success' => false,
                'message' => 'Konfigurasi verifikasi keamanan belum tersedia. Silakan hubungi administrator.',
            ];
        }

        $payload = [
            'secret' => $secretKey,
            'response' => $token,
        ];

        if ($remoteIp !== null && $remoteIp !== '') {
            $payload['remoteip'] = $remoteIp;
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(3)
                ->timeout(8)
                ->post(self::SITEVERIFY_URL, $payload);
        } catch (ConnectionException) {
            return [
                'success' => false,
                'message' => 'Tidak dapat terhubung ke server verifikasi Cloudflare. Periksa koneksi internet atau konfigurasi SSL PHP.',
            ];
        }

        if (! $response->successful()) {
            return [
                'success' => false,
                'message' => 'Server verifikasi Cloudflare sedang bermasalah. Silakan coba lagi.',
            ];
        }

        if ($response->json('success') === true) {
            return [
                'success' => true,
                'message' => null,
            ];
        }

        $errorCodes = $response->json('error-codes', []);

        if (is_array($errorCodes) && in_array('timeout-or-duplicate', $errorCodes, true)) {
            return [
                'success' => false,
                'message' => 'Token verifikasi telah kedaluwarsa atau sudah digunakan. Silakan ulangi.',
            ];
        }

        return [
            'success' => false,
            'message' => 'Verifikasi keamanan gagal. Silakan ulangi.',
        ];
    }
}
