<?php

declare(strict_types=1);

namespace App\Contracts;

interface ProductCacheInterface
{
    public function has(string $id): bool;

    public function get(string $id): ?array;

    /** Cache is infinite — no TTL needed per spec. */
    public function set(string $id, array $data): void;
}
