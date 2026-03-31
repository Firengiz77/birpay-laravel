<?php

return [
    'merchant_id'   => env('BIRPAY_MERCHANT_ID', ''),
    'terminal_id'   => env('BIRPAY_TERMINAL_ID', ''),
    'client_id'     => env('BIRPAY_CLIENT_ID', ''),
    'client_secret' => env('BIRPAY_CLIENT_SECRET', ''),
    'return_url'    => env('BIRPAY_RETURN_URL', ''),
    'scope'         => env('BIRPAY_SCOPE', 'email'),
    'type'          => env('BIRPAY_TYPE', 'REDIRECT'),
    'base_url'      => env('BIRPAY_BASE_URL', 'https://api.birpay.az/v1/payments'),
    'token_url'     => env('BIRPAY_TOKEN_URL', 'https://api.birpay.az/oauth2/token'),
    'log_channel'   => env('BIRPAY_LOG_CHANNEL', 'stack'),
];
