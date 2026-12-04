<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Episode;

final class ByEpisodeId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'episodeId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'episodeId' => 'episodeId',
        ],
        'query' => [],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'episodeId' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $episodeId;
}
