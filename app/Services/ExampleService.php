<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExampleService
{
    public function getAll(string $table): Collection
    {
        return DB::table($table)->get();
    }

    public function find(string $table, int|string $id): object|null
    {
        return DB::table($table)->where('id', $id)->first();
    }

    public function create(string $table, array $data): int
    {
        return DB::table($table)->insertGetId($data);
    }

    public function update(string $table, int|string $id, array $data): int
    {
        return DB::table($table)
            ->where('id', $id)
            ->update($data);
    }

    public function delete(string $table, int|string $id): int
    {
        return DB::table($table)
            ->where('id', $id)
            ->delete();
    }

    public function paginate(string $table, int $perPage = 10)
    {
        return DB::table($table)->paginate($perPage);
    }

    public function transaction(callable $callback): mixed
    {
        return DB::transaction($callback);
    }

    public function bulkInsert(string $table, array $data): bool
    {
        return DB::table($table)->insert($data);
    }

    public function count(string $table): int
    {
        return DB::table($table)->count();
    }

    public function sum(string $table, string $column): float|int
    {
        return DB::table($table)->sum($column);
    }
}
