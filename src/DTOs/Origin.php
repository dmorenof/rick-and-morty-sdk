<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class Origin extends \SDKGenerator\Runtime\DTO
{
    public string $name;
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
