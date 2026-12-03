<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class RootResource extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** GET / [operationId: resources] */
    /**
     * Resources
     */
    public static function get(): \RickAndMortySDK\Responses\Get
    {
        return self::client()->resource(\RickAndMortySDK\Resources\RootResource::class)->get();
    }
}
