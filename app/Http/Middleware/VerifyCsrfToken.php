<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Webhook dari server Midtrans (tidak membawa token CSRF).
        // Keamanan dijamin karena status selalu diverifikasi ulang ke API Midtrans.
        'midtrans/callback',
    ];
}
