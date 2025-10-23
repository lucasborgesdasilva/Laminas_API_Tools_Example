<?php
return [
    'router' => [
        'routes' => [
            'lamina-api-example.rest.users' => [
                'type' => 'Segment',
                'options' => [
                    'route' => '/users[/:users_id]',
                    'defaults' => [
                        'controller' => 'LaminaApiExample\\V1\\Rest\\Users\\Controller',
                    ],
                ],
            ],
        ],
    ],
    'api-tools-versioning' => [
        'uri' => [
            0 => 'lamina-api-example.rest.users',
        ],
    ],
    'api-tools-rest' => [
        'LaminaApiExample\\V1\\Rest\\Users\\Controller' => [
            'listener' => 'LaminaApiExample\\V1\\Rest\\Users\\UsersResource',
            'route_name' => 'lamina-api-example.rest.users',
            'route_identifier_name' => 'users_id',
            'collection_name' => 'users',
            'entity_http_methods' => [
                0 => 'GET',
                1 => 'PATCH',
                2 => 'PUT',
                3 => 'DELETE',
            ],
            'collection_http_methods' => [
                0 => 'GET',
                1 => 'POST',
            ],
            'collection_query_whitelist' => [],
            'page_size' => 25,
            'page_size_param' => null,
            'entity_class' => \LaminaApiExample\V1\Rest\Users\UsersEntity::class,
            'collection_class' => \LaminaApiExample\V1\Rest\Users\UsersCollection::class,
            'service_name' => 'users',
        ],
    ],
    'api-tools-content-negotiation' => [
        'controllers' => [
            'LaminaApiExample\\V1\\Rest\\Users\\Controller' => 'HalJson',
        ],
        'accept_whitelist' => [
            'LaminaApiExample\\V1\\Rest\\Users\\Controller' => [
                0 => 'application/vnd.lamina-api-example.v1+json',
                1 => 'application/hal+json',
                2 => 'application/json',
            ],
        ],
        'content_type_whitelist' => [
            'LaminaApiExample\\V1\\Rest\\Users\\Controller' => [
                0 => 'application/vnd.lamina-api-example.v1+json',
                1 => 'application/json',
            ],
        ],
    ],
    'api-tools-hal' => [
        'metadata_map' => [
            \LaminaApiExample\V1\Rest\Users\UsersEntity::class => [
                'entity_identifier_name' => 'id',
                'route_name' => 'lamina-api-example.rest.users',
                'route_identifier_name' => 'users_id',
                'hydrator' => \Laminas\Hydrator\ArraySerializableHydrator::class,
            ],
            \LaminaApiExample\V1\Rest\Users\UsersCollection::class => [
                'entity_identifier_name' => 'id',
                'route_name' => 'lamina-api-example.rest.users',
                'route_identifier_name' => 'users_id',
                'is_collection' => true,
            ],
        ],
    ],
    'api-tools' => [
        'db-connected' => [
            'LaminaApiExample\\V1\\Rest\\Users\\UsersResource' => [
                'adapter_name' => 'dummy',
                'table_name' => 'users',
                'hydrator_name' => \Laminas\Hydrator\ArraySerializableHydrator::class,
                'controller_service_name' => 'LaminaApiExample\\V1\\Rest\\Users\\Controller',
                'entity_identifier_name' => 'id',
            ],
        ],
    ],
    'api-tools-content-validation' => [
        'LaminaApiExample\\V1\\Rest\\Users\\Controller' => [
            'input_filter' => 'LaminaApiExample\\V1\\Rest\\Users\\Validator',
        ],
    ],
    'input_filter_specs' => [
        'LaminaApiExample\\V1\\Rest\\Users\\Validator' => [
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
