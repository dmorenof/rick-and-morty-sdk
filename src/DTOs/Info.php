<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class Info extends \SDKGenerator\Runtime\DTO
{
    public int $count;
    public ?string $next;
    public int $pages;
    public ?string $prev;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'next' => $value === null || is_string($value) ? $this->next = $value : parent::assignMember($name, $value),
            'pages' => is_int($value) ? $this->pages = $value : parent::assignMember($name, $value),
            'prev' => $value === null || is_string($value) ? $this->prev = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
