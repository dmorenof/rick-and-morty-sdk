<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses\Graphql\Post\Data\Characters;

final class CharactersInfoResponse extends \SDKGenerator\Runtime\DTO
{
    public int $count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
