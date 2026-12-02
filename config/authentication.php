
<?php

return [
    'jwt' => [
        'access_ttl' => (int) env('AUTH_JWT_ACCESS_TTL', 60),
        'refresh_ttl' => (int) env('AUTH_JWT_REFRESH_TTL', 20160),
    ],

    'otp' => [
        'length' => 6,
        'ttl_minutes' => 5,
        'max_attempts' => 3,
        'resend_delay_seconds' => 60,
        'max_resends' => 5,
        'user_hourly_limit' => 6,
        'ip_hourly_limit' => 20,
    ],

    'trusted_devices' => [
        'ttl_days' => 7,
        'cookie_name' => 'login_device',
        'cookie_http_only' => true,
        'cookie_secure' => env('AUTH_DEVICE_COOKIE_SECURE', env('APP_ENV') === 'production'),
        'cookie_same_site' => 'lax',
    ],

    'captcha' => [
        'required_for' => [
            'login',
            'registration',
            'password_reset',
        ],
        'token_ttl_minutes' => 5,
        'challenge_ttl_minutes' => 5,
        'max_attempts' => 5,
    ],

    'form_security' => [
        'token_ttl_minutes' => 15,
        'minimum_submission_seconds' => 2,
        'honeypot_field' => 'website',
    ],

    'password' => [
        'min_length' => 10,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_number' => true,
        'require_symbol' => true,
        'prevent_reuse' => true,
    ],

    'rate_limits' => [
        'login_attempts' => 5,
        'login_decay_seconds' => 300,
        'otp_requests' => 5,
        'otp_decay_seconds' => 300,

        'categories_search_per_minute' => 20,
        'categories_search_per_hour' => 100,

        'search_post_per_minute' => 20,
        'search_post_per_hour' => 100,
    ],
];
