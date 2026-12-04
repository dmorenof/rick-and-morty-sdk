<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfEpisodeOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Episode::class, \RickAndMortySDK\Collections\OneOfEpisodeOrListVariant2Array\ListVariant2Collection::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'Episode',
        ],
        [
            'kind' => 'array',
            'items' => [
                'kind' => 'reference',
                'ref' => 'Episode',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Episode' => [
            'kind' => 'object',
            'properties' => [
                'air_date' => [
                    'kind' => 'string',
                ],
                'characters' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                    ],
                ],
                'created' => [
                    'kind' => 'string',
                ],
                'episode' => [
                    'kind' => 'string',
                ],
                'id' => [
                    'kind' => 'integer',
                ],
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
