<?php

declare(strict_types=1);

namespace RickAndMortySDK\GetParams;

final class Episode extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'episode' => 'episode',
            'name' => 'name',
        ],
        'header' => [],
    ];

    public ?string $episode;
    public ?string $name;
}
