<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Local Testing Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration allows you to test different themes using localhost
    | with different ports instead of custom domains. Each site can be
    | accessed via localhost:PORT format.
    |
    */

    'testing' => [
        'enabled' => true,
        'sites' => [
            [
                'name' => 'Portal Utama',
                'domain' => 'localhost',
                'port' => 8001,
                'theme' => 'portal-utama',
                'description' => 'Professional news portal (CNN/Detik style)',
            ],
            [
                'name' => 'Sport Mania',
                'domain' => 'localhost',
                'port' => 8002,
                'theme' => 'sport-mania',
                'description' => 'High-energy sports news with dark mode & neon accents',
            ],
            [
                'name' => 'Tech Daily',
                'domain' => 'localhost',
                'port' => 8003,
                'theme' => 'tech-daily',
                'description' => 'Futuristic tech news with purple/cyan gradients',
            ],
            [
                'name' => 'Lifestyle Buzz',
                'domain' => 'localhost',
                'port' => 8004,
                'theme' => 'lifestyle-buzz',
                'description' => 'Trendy lifestyle magazine with Pinterest-style layout',
            ],
            [
                'name' => 'Politics Paper',
                'domain' => 'localhost',
                'port' => 8005,
                'theme' => 'politics-paper',
                'description' => 'Classic newspaper style for political news',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Alternative IP-based Testing
    |--------------------------------------------------------------------------
    |
    | You can also use 127.0.0.1 with different ports if localhost conflicts
    |
    */

    'alternative' => [
        'enabled' => false, // Set to true to use 127.0.0.1 instead
        'sites' => [
            [
                'name' => 'Portal Utama',
                'domain' => '127.0.0.1',
                'port' => 8001,
                'theme' => 'portal-utama',
            ],
            [
                'name' => 'Sport Mania',
                'domain' => '127.0.0.1',
                'port' => 8002,
                'theme' => 'sport-mania',
            ],
            [
                'name' => 'Tech Daily',
                'domain' => '127.0.0.1',
                'port' => 8003,
                'theme' => 'tech-daily',
            ],
            [
                'name' => 'Lifestyle Buzz',
                'domain' => '127.0.0.1',
                'port' => 8004,
                'theme' => 'lifestyle-buzz',
            ],
            [
                'name' => 'Politics Paper',
                'domain' => '127.0.0.1',
                'port' => 8005,
                'theme' => 'politics-paper',
            ],
        ],
    ],
];