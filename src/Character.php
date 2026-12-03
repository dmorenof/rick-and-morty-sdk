<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class Character extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** GET /character [operationId: getAllCharacters] */
    /**
     * Get all characters
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public static function get(?\RickAndMortySDK\GetParams\Character $params = null): \RickAndMortySDK\Responses\Character\Get
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Character::class)->get($params);
    }

    /** GET /character/{id} [operationId: getASingleCharacter] */
    /**
     * Get a single character
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public static function getById(\RickAndMortySDK\PathParams\Character\ById $identifier, ?\RickAndMortySDK\GetParams\Character\ById $params = null): \RickAndMortySDK\DTOs\OneOfCharacterOrList
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Character::class)->getById($identifier, $params);
    }
}
