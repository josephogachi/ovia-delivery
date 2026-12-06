<?php

/*
| One place for the business details used by the policies, search-engine data and footer.
| Check every value before going live.
*/
return [
    'name'        => 'Ovia',
    'legal_name'  => env('OVIA_LEGAL_NAME', 'Ovia'),
    'description' => 'Order your favorite foods from Ovia in Kilimani, Nairobi and get them at your door in less than 30 minutes.',

    'phone'       => '07445567785',
    'order_email' => 'order@ovia.co.ke',
    'info_email'  => 'info@ovia.co.ke',
    // where people send privacy requests (access, correction, deletion)
    'privacy_email' => env('OVIA_PRIVACY_EMAIL', 'info@ovia.co.ke'),

    'street'  => 'Highlands Suites, Chania Avenue, Kilimani',
    'city'    => 'Nairobi',
    'country' => 'Kenya',

    // Office of the Data Protection Commissioner registration number (shown in the policy when set)
    'odpc_registration' => env('OVIA_ODPC_REG'),

    // Google Analytics 4 measurement id, e.g. G-XXXXXXXXXX. Leave empty for no analytics at all.
    'analytics_id' => env('ANALYTICS_ID'),

    // the Claude model used for the dashboard's AI summary
    'ai_model' => env('OVIA_AI_MODEL', 'claude-sonnet-5-5'),

    'legal_updated' => '5 December 2026',
];