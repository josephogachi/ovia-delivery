<?php

return [
    // sandbox | production
    'env' => env('MPESA_ENV', 'sandbox'),

    'consumer_key'    => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),

    // Paybill number, or the Store number if you use a Till (Buy Goods)
    'shortcode' => env('MPESA_SHORTCODE', '174379'),
    // Only for Till: the Till number. Leave empty for Paybill (defaults to the shortcode).
    'party_b'   => env('MPESA_PARTY_B'),
    'passkey'   => env('MPESA_PASSKEY'),

    // CustomerPayBillOnline (Paybill) | CustomerBuyGoodsOnline (Till)
    'transaction_type' => env('MPESA_TRANSACTION_TYPE', 'CustomerPayBillOnline'),

    // Random string; it is part of the callback URL so strangers cannot fake payments
    'callback_secret' => env('MPESA_CALLBACK_SECRET'),
    // Optional full override, e.g. your tunnel URL while developing locally
    'callback_url'    => env('MPESA_CALLBACK_URL'),
];