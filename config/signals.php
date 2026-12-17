<?php

declare(strict_types=1);

return [
    'owner' => [
        'enabled' => false,
        'include_global' => false,
        'auto_assign_on_create' => true,
    ],
    'integrations' => [
        'browser' => [
            'enabled' => true,
            'consent' => ['enabled' => true],
            'auto_register_middleware' => true,
            'middleware_group' => 'web',
            'auto_inject' => false,
            'interaction_tracking' => [
                'enabled' => true,
                'include_rules_without_selector' => false,
                'inline_attributes' => ['enabled' => true],
            ],
            'tracked_property' => [
                'auto_create' => true,
                'slug' => 'saiffilfariz-website',
                'name' => 'Saiffil Fariz Website',
            ],
            'identify' => ['enabled' => false],
            'geolocation' => ['enabled' => false],
        ],
    ],
];
