<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Fonnte API Base URL
    |--------------------------------------------------------------------------
    */
    'base_url' => env('FONNTE_BASE_URL', 'https://api.fonnte.com'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Timeout (detik)
    |--------------------------------------------------------------------------
    | Timeout untuk semua request ke Fonnte, supaya request tidak menggantung
    | lama jika Fonnte sedang down/lambat.
    */
    'timeout' => env('FONNTE_TIMEOUT', 15),

    /*
    |--------------------------------------------------------------------------
    | Polling / Cache Settings
    |--------------------------------------------------------------------------
    */
    'status_cache_seconds' => env('FONNTE_STATUS_CACHE_SECONDS', 3),

    /*
    |--------------------------------------------------------------------------
    | QR Expiry (detik)
    |--------------------------------------------------------------------------
    | Berapa lama auto-polling status akan berjalan sebelum dianggap timeout
    | dan QR kedaluwarsa (sesuai kesepakatan: 2 menit).
    */
    'qr_polling_timeout' => env('FONNTE_QR_POLLING_TIMEOUT', 120),

];