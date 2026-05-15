<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\ProductCacheInterface;
use App\Contracts\ProductCounterInterface;
use App\Contracts\ProductRepositoryInterface;
use App\DTO\Product;

/**
 * Implements the workflow from the assignment:
 *
 *  1. Check cache → return if hit
 *  2. Fetch from repository (ES or MySQL) → store in cache
 *  3. Increment hit counter
 *  4. Return product
 */
readonly class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $repository,
        private ProductCacheInterface      $cache,
        private ProductCounterInterface    $counter,
    ) {}

    public function getProduct(string $id): Product
    {
        if ($this->cache->has($id)) {
            $product = $this->cache->get($id);
        } else {
            $product = $this->repository->findById($id);
            $this->cache->set($id, $product);
        }

        $this->counter->increment($id);

        return $product;
    }
}
