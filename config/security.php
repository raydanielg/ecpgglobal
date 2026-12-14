<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    | CSP is enforced by default with a policy compatible with Livewire/Alpine
    | (which require script evaluation). Set SECURITY_CSP_REPORT_ONLY=true to
    | trial a stricter policy via SECURITY_CSP before enforcing it.
    */
    'headers' => [
        'x_content_type_options' => 'nosniff',
        'referrer_policy' => 'strict-origin-when-cross-origin',
        'permissions_policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
        'frame_options' => 'SAMEORIGIN',
        'cross_origin_opener_policy' => 'same-origin',
    ],

    'hsts' => [
        // HSTS is only sent over HTTPS responses and only when enabled.
        'enabled' => env('SECURITY_HSTS', true),
        'value' => env('SECURITY_HSTS_VALUE', 'max-age=31536000; includeSubDomains'),
    ],

    'csp' => [
        'report_only' => env('SECURITY_CSP_REPORT_ONLY', false),
        // Override the whole policy via env if needed (single line).
        'policy' => env('SECURITY_CSP', implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ])),
    ],
];
