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

];
