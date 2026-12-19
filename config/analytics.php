<?php

return [

    /*
    |--------------------------------------------------------------------------
    | GA4 Property
    |--------------------------------------------------------------------------
    |
    | The numeric property ID from Google Analytics (Admin -> Property
    | Settings), not the measurement ID (G-XXXX).
    |
    */
    'property_id' => env('ANALYTICS_PROPERTY_ID'),

    /*
    |--------------------------------------------------------------------------
    | Service Account Credentials
    |--------------------------------------------------------------------------
    |
    | Path to the service account JSON key. On Render, upload the file as a
    | Secret File and point this at its mount path (e.g. /etc/secrets/ga.json).
    | Never commit the key to the repository.
    |
    */
    'credentials_json' => env('ANALYTICS_CREDENTIALS_JSON', storage_path('app/analytics/service-account.json')),

    /*
    |--------------------------------------------------------------------------
    | OAuth Refresh Token (alternative to a service account)
    |--------------------------------------------------------------------------
    |
    | When GA4 refuses service account access, authorize your own Google
    | account once and store the refresh token instead. Create an OAuth
    | client (Desktop app) in Google Cloud to obtain these values.
    |
    */
    'client_id' => env('GA_CLIENT_ID'),

    'client_secret' => env('GA_CLIENT_SECRET'),

    'refresh_token' => env('GA_REFRESH_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Search Console Property
    |--------------------------------------------------------------------------
    |
    | The exact URL-prefix property verified in Google Search Console,
    | including the trailing slash.
    |
    */
    'search_console_site' => env('SEARCH_CONSOLE_SITE_URL', 'https://portfolio-l89r.onrender.com/'),
];
