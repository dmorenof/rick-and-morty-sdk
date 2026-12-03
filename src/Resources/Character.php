<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class Character extends \RickAndMortySDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/character',
        'responseType' => '\\RickAndMortySDK\\Responses\\Character\\Get',
    ];

    /**
     * Get all characters
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public function get(?\RickAndMortySDK\GetParams\Character $params = null): \RickAndMortySDK\Responses\Character\Get
    {
        /** @var \RickAndMortySDK\Responses\Character\Get $result */
        $result = $this->executeArguments(self::operation(self::GET), parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/character/{id}',
        'responseType' => '\\RickAndMortySDK\\DTOs\\OneOfCharacterOrList',
        'validation' => [
            'id' => [
                'items' => [
                    'type' => 'int',
                    'rules' => [],
                ],
            ],
        ],
        'pathSerialization' => [
            'id' => 'csv',
        ],
    ];

    /**
     * Get a single character
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public function getById(\RickAndMortySDK\PathParams\Character\ById $identifier, ?\RickAndMortySDK\GetParams\Character\ById $params = null): \RickAndMortySDK\DTOs\OneOfCharacterOrList
    {
        /** @var \RickAndMortySDK\DTOs\OneOfCharacterOrList $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
