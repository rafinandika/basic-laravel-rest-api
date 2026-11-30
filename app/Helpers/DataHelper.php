<?php

namespace App\Helpers;

use Illuminate\Support\Collection;

class DataHelper
{
    public static function collection(array $data = []): Collection
    {
        return collect($data);
    }

    public static function filter(array $data, callable $callback): Collection
    {
        return collect($data)->filter($callback)->values();
    }

    public static function search(
        array $data,
        string $key,
        mixed $keyword
    ): Collection {
        return collect($data)
            ->filter(fn ($item) =>
                isset($item[$key]) &&
                str_contains(
                    strtolower((string) $item[$key]),
                    strtolower((string) $keyword)
                )
            )
            ->values();
    }

    public static function sort(
        array $data,
        string $key,
        string $direction = 'asc'
    ): Collection {
        $collection = collect($data);

        return $direction === 'desc'
            ? $collection->sortByDesc($key)->values()
            : $collection->sortBy($key)->values();
    }

    public static function group(array $data, string $key): Collection
    {
        return collect($data)->groupBy($key);
    }

    public static function map(array $data, callable $callback): Collection
    {
        return collect($data)->map($callback);
    }

    public static function unique(array $data, ?string $key = null): Collection
    {
        return collect($data)
            ->unique($key)
            ->values();
    }

    public static function pluck(array $data, string $key): Collection
    {
        return collect($data)->pluck($key);
    }
}
