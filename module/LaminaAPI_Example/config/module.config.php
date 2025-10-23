<?php
return [
    'router' => [
        'routes' => [],
    ],
    'api-tools-versioning' => [
        'uri' => [],
    ],
    'api-tools-rest' => [],
    'api-tools-content-negotiation' => [
        'controllers' => [],
        'accept_whitelist' => [],
        'content_type_whitelist' => [],
    ],
    'api-tools-hal' => [
        'metadata_map' => [],
    ],
    'api-tools' => [
        'db-connected' => [],
    ],
    'api-tools-content-validation' => [],
    'input_filter_specs' => [
        'LaminaAPI_Example\\V1\\Rest\\Users\\Validator' => [
            0 => [
                'name' => 'id',
                'required' => false,
                'filters' => [
                    0 => [
                        'name' => \Laminas\Filter\StripTags::class,
                    ],
                    1 => [
                        'name' => \Laminas\Filter\Digits::class,
                    ],
                ],
                'validators' => [],
            ],
            1 => [
                'name' => 'name',
                'required' => false,
                'filters' => [],
                'validators' => [],
            ],
            2 => [
                'name' => 'email',
                'required' => false,
                'filters' => [],
                'validators' => [],
            ],
        ],
    ],
];
