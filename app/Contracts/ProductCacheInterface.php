<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Product;

interface ProductCacheInterface
{
    public function has(string $id): bool;

    public function get(string $id): ?Product;

    /** Cache is infinite — no TTL needed per spec. */
    public function set(string $id, Product $product): void;
}
