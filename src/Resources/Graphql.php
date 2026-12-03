<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class Graphql extends \RickAndMortySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/graphql',
        'responseType' => '\\RickAndMortySDK\\Responses\\Graphql\\Post',
        'serverUrl' => 'https://rickandmortyapi.com',
        'requestBody' => [
            'type' => '\\RickAndMortySDK\\Requests\\Graphql\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * GraphQL
     */
    public function post(\RickAndMortySDK\Requests\Graphql\Post $payload): \RickAndMortySDK\Responses\Graphql\Post
    {
        /** @var \RickAndMortySDK\Responses\Graphql\Post $result */
        $result = $this->executeBody(self::operation(self::POST), $payload);
        return $result;
    }
}
