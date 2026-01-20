<?php

return [
    // Path to your Firebase service account JSON file
    'credentials_json' => env('FIREBASE_CREDENTIALS_JSON', storage_path('app/firebase-auth.json')),

    // Or load JSON directly as string (safer for some deployments)
    // 'credentials_json_string' => env('FIREBASE_CREDENTIALS_JSON_STRING'),

    // Auto-detected from JSON, but you can override
    'project_id' => env('FIREBASE_PROJECT_ID'),
];
