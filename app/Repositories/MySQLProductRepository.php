<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\DTO\Product;
use App\Drivers\IMySQLDriver;

readonly class MySQLProductRepository implements ProductRepositoryInterface
{
    public function __construct(private IMySQLDriver $driver) {}

    public function findById(string $id): Product
    {
        return Product::fromArray($this->driver->findProduct($id));
    }
}
