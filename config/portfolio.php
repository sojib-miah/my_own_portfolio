<?php

return [
    // Used once by AdminSeeder. Leave the password empty to have one generated and printed.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // The admin panel has no use for public sign-ups, so they are off unless enabled.
    'allow_registration' => (bool) env('ALLOW_REGISTRATION', false),
];
