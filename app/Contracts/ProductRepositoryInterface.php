<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Product;

interface ProductRepositoryInterface
{
    /**
     * Fetch a product by its ID.
     * Implementors are guaranteed a result — not-found handling is out of scope.
     */
    public function findById(string $id): Product;
}
