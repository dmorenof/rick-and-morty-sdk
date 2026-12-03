<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses\Graphql\Post\Data;

final class DataCharactersResponse extends \Dmorenof\SdkRuntime\DTO
{
    public \RickAndMortySDK\Responses\Graphql\Post\Data\Characters\CharactersInfoResponse $info;
    public \RickAndMortySDK\Collections\Graphql\Post\Data\Characters\CharactersResultsCollection $results;
}
