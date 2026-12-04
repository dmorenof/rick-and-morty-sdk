<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class Location extends \SDKGenerator\Runtime\DTO
{
    public string $created;
    public string $dimension;
    public int $id;
    public string $name;
    public \RickAndMortySDK\Collections\StringCollection $residents;
    public string $type;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'created' => is_string($value) ? $this->created = $value : parent::assignMember($name, $value),
            'dimension' => is_string($value) ? $this->dimension = $value : parent::assignMember($name, $value),
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'residents' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->residents = new \RickAndMortySDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
