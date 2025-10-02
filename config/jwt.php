<?php

return [
    'jwks_uri' => env('JWKS_URI', ''),
    'issuer' => env('JWT_ISSUER', ''),
    'required_aud' => env('JWT_REQUIRED_AUD', 'payments'),
    'clock_skew' => (int) env('JWT_CLOCK_SKEW', 60),
];
