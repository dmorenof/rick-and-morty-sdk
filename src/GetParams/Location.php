<?php

declare(strict_types=1);

namespace RickAndMortySDK\GetParams;

final class Location extends \Dmorenof\SdkRuntime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'dimension' => 'dimension',
            'name' => 'name',
            'type' => 'type',
        ],
        'header' => [],
    ];

    public ?string $dimension;
    public ?string $name;
    public ?string $type;
}
