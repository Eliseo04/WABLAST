<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGatewayService
{
    protected ?string $token;
    protected string $url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->url   = config('services.fonnte.url', 'https://api.fonnte.com/send');
    }

    /**
     * Kirim satu pesan WhatsApp lewat Fonnte.
     *
     * @param  string  $phoneNumber  Nomor tujuan, format bebas (062xxx, 8xxx, +62xxx)
     * @param  string  $message      Isi pesan
     * @return array{success: bool, error: ?string, raw: ?array}
     */
    public function send(string $phoneNumber, string $message): array
    {
        if (empty($this->token)) {
            Log::warning('Fonnte token belum diisi di .env (FONNTE_TOKEN).');

            return [
                'success' => false,
                'error'   => 'Token Fonnte belum dikonfigurasi.',
                'raw'     => null,
            ];
        }

        $target = $this->normalizePhoneNumber($phoneNumber);

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->asForm()->post($this->url, [
                'target'  => $target,
                'message' => $message,
            ]);

            $body = $response->json();

            // Fonnte biasanya balikin { "status": true/false, "reason": "...", ... }
            $isSuccess = $response->successful() && (($body['status'] ?? false) === true);

            if (!$isSuccess) {
                Log::warning('Fonnte gagal kirim pesan', [
                    'target'   => $target,
                    'response' => $body,
                    'http'     => $response->status(),
                ]);
            }

            return [
                'success' => $isSuccess,
                'error'   => $isSuccess ? null : ($body['reason'] ?? $body['message'] ?? 'Gagal mengirim pesan via Fonnte.'),
                'raw'     => $body,
            ];
        } catch (\Throwable $e) {
            Log::error('Fonnte request error: ' . $e->getMessage());

            return [
                'success' => false,
                'error'   => 'Tidak bisa menghubungi Fonnte: ' . $e->getMessage(),
                'raw'     => null,

                'fonnte' => [
                    'token' => env('FONNTE_TOKEN'),
                    'url'   => env('FONNTE_API_URL', 'https://api.fonnte.com/send'),
                ],
            ];
        }
    }

    /**
     * Fonnte cukup fleksibel soal format nomor, tapi supaya konsisten
     * kita pastikan formatnya diawali 62 (bukan 0 atau +62).
     */
    protected function normalizePhoneNumber(string $phoneNumber): string
    {
        $number = preg_replace('/[^0-9]/', '', $phoneNumber); // buang spasi, +, -, dll

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (!str_starts_with($number, '62')) {
            $number = '62' . $number;
        }

        return $number;
    }
    
}