<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public string $characters;
    public string $episodes;
    public string $locations;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'characters' => is_string($value) ? $this->characters = $value : parent::assignMember($name, $value),
            'episodes' => is_string($value) ? $this->episodes = $value : parent::assignMember($name, $value),
            'locations' => is_string($value) ? $this->locations = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
