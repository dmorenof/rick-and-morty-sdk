<?php

declare(strict_types=1);

namespace RickAndMortySDK\GetParams;

final class Character extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'gender' => 'gender',
            'name' => 'name',
            'page' => 'page',
            'species' => 'species',
            'status' => 'status',
            'type' => 'type',
        ],
        'header' => [],
    ];

    public ?string $gender;
    public ?string $name;
    public ?int $page;
    public ?string $species;
    public ?string $status;
    public ?string $type;
}
