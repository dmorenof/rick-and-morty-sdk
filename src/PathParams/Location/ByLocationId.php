<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Location;

final class ByLocationId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'locationId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'locationId' => 'locationId',
        ],
        'query' => [],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'locationId' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $locationId;
}
