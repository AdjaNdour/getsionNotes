<?php

namespace App\Models\DTO;

class FilteredModel
{
    private array $tabFilter = [];

    public function addFilter(?string $key, mixed $value): void
    {
        $this->tabFilter[$key] = $value;
    }

    public function setFilter(?string $key, mixed $value): void
    {
        $this->tabFilter[$key] = $value;
    }

    public function getFilters(): array
    {
        return $this->tabFilter;
    }

    public function getFilter(string $key): mixed
    {
        return $this->tabFilter[$key] ?? null;
    }

    public function removeFilter(string $key): void
    {
        unset($this->tabFilter[$key]);
    }

    public function hasFilter(string $key): bool
    {
        return isset($this->tabFilter[$key]);
    }
}
