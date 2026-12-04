<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Character;

final class ById extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'id' => 'id',
        ],
        'query' => [],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'id' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $id;
}
