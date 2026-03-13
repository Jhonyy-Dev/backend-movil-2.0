<?php

return [
    'fcm' => [
        'project_id' => env('FIREBASE_PROJECT_ID', 'trust-country-72792'),
    ],

    'admin_sdk' => [
        'credentials_path' => env('FIREBASE_CREDENTIALS_PATH', storage_path('app/firebase-credentials.json')),
    ],
];
