<?php

return [
    'default' => 'default',
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'TindApp API',
                'description' => 'Tinder-like dating app API documentation',
                'version' => '1.0.0',
                'host' => 'localhost:8000',
                'basePath' => '/api',
                'schemes' => ['http', 'https'],
                'consumes' => ['application/json'],
                'produces' => ['application/json'],
            ],

            'routes' => [
                'api' => 'api/v1/*',
            ],

            'paths' => [
                'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
                'exclude_methods' => env('L5_SWAGGER_EXCLUDE_METHODS', []),
                'exclude_paths' => [],
            ],

            'servers' => [
                [
                    'url' => env('L5_SWAGGER_SERVER_URL_1', 'http://localhost:8000/api'),
                    'description' => 'Development Server',
                ],
            ],

            'info' => [
                'description' => 'TindApp - A Tinder-like dating application',
                'termsOfService' => env('L5_SWAGGER_TERMS_OF_SERVICE', 'http://swagger.io/terms/'),
                'contact' => [
                    'email' => env('L5_SWAGGER_CONTACT_EMAIL', 'admin@tindapp.com'),
                ],
            ],

            'models' => [
                'default' => 'json',
            ],

            'security' => [],

            'securitySchemes' => [
                'api_key' => [
                    'type' => 'apiKey',
                    'description' => 'API Key Authentication',
                    'name' => 'X-API-Key',
                    'in' => 'header',
                ],
            ],
        ],
    ],

    'defaults' => [
        'ui' => [
            'tryItOutEnabled' => env('L5_SWAGGER_UI_TRY_IT_OUT_ENABLED', true),
        ],
    ],

    'paths' => [
        'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),
        'docs_json' => 'api-docs.json',
        'docs_yaml' => 'api-docs.yaml',
        'format_to_yml' => env('L5_FORMAT_TO_YML', false),
        'docs' => 'docs',
        'views' => base_path('resources/views/vendor/l5-swagger'),
        'register_routes' => env('L5_SWAGGER_REGISTER_ROUTES', true),
        'assets' => base_path('resources/views/vendor/l5-swagger/assets'),
        'doc_expansion' => env('L5_SWAGGER_DOC_EXPANSION', 'none'),
        'deepLinking' => env('L5_SWAGGER_DEEP_LINKING', false),
        'presets' => [
            'apis' => base_path('resources/docs/swagger/presets/apis.json'),
            'security-schemes' => base_path('resources/docs/swagger/presets/security-schemes.json'),
        ],
        'touch' => [],
    ],

    'enabled' => env('L5_SWAGGER_ENABLED', true),
];
