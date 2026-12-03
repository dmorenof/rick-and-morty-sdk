<?php

declare(strict_types=1);

namespace RickAndMortySDK\GetParams\Character;

final class ById extends \Dmorenof\SdkRuntime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'page' => 'page',
        ],
        'header' => [],
    ];

    public ?int $page;
}
