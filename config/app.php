<?php

return [

    'name' => env('APP_NAME', 'NexusGrow Digital'),

    'env' => env('APP_ENV', 'production'),

    'debug' => (bool) env('APP_DEBUG', false),

    'url' => env('APP_URL', 'http://localhost'),

    'asset_url' => env('ASSET_URL'),

    'timezone' => 'Asia/Kolkata',

    'locale' => 'en',

    'fallback_locale' => 'en',

    'faker_locale' => 'en_IN',

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'maintenance' => [
        'driver' => 'file',
    ],

    // Google Analytics
    'ga_measurement_id' => env('GA_MEASUREMENT_ID'),

    // Admin Notification Email
    'admin_email' => env('ADMIN_EMAIL', 'admin@nexusgrow.com'),

    // Company Info (used in views)
    'company' => [
        'name'    => env('COMPANY_NAME', 'NexusGrow Digital'),
        'phone'   => env('COMPANY_PHONE', '+91-11-4567-8900'),
        'email'   => env('COMPANY_EMAIL', 'info@nexusgrow.com'),
        'address' => env('COMPANY_ADDRESS', 'Level 12, Cyber Hub, DLF Cyber City, Gurugram, Haryana 122002, India'),
    ],

    'providers' => Illuminate\Support\ServiceProvider::defaultProviders()->toArray(),

    'aliases' => Illuminate\Support\Facades\Facade::defaultAliases()->toArray(),

];
