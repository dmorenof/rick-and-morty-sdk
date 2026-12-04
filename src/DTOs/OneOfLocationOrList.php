<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfLocationOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Location::class, \RickAndMortySDK\Collections\OneOfLocationOrListVariant2Array\ListVariant2Collection::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'Location',
        ],
        [
            'kind' => 'array',
            'items' => [
                'kind' => 'reference',
                'ref' => 'Location',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Location' => [
            'kind' => 'object',
            'properties' => [
                'created' => [
                    'kind' => 'string',
                ],
                'dimension' => [
                    'kind' => 'string',
                ],
                'id' => [
                    'kind' => 'integer',
                ],
                'name' => [
                    'kind' => 'string',
                ],
                'residents' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                    ],
                ],
                'type' => [
                    'kind' => 'string',
                ],
                'url' => [
                    'kind' => 'string',
                ],
            ],
        ],
    ];
}
