<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfCharacterOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Character::class, \RickAndMortySDK\Collections\ListVariant2Collection::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'Character',
        ],
        [
            'kind' => 'array',
            'items' => [
                'kind' => 'reference',
                'ref' => 'Character',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Character' => [
            'kind' => 'object',
            'properties' => [
                'created' => [
                    'kind' => 'string',
                ],
                'episode' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                    ],
                ],
                'gender' => [
                    'kind' => 'string',
                ],
                'id' => [
                    'kind' => 'integer',
                ],
                'image' => [
                    'kind' => 'string',
                ],
                'location' => [
                    'kind' => 'reference',
                    'ref' => 'Origin',
                ],
                'name' => [
                    'kind' => 'string',
                ],
                'origin' => [
                    'kind' => 'reference',
                    'ref' => 'Origin',
                ],
                'species' => [
                    'kind' => 'string',
                ],
                'status' => [
                    'kind' => 'string',
                ],
                'type' => [
                    'kind' => 'string',
                ],
                'url' => [
                    'kind' => 'string',
                ],
            ],
        ],
        'Origin' => [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'string',
                ],
                'url' => [
                    'kind' => 'string',
                ],
            ],
        ],
    ];
}
