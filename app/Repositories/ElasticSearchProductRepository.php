<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\DTO\Product;
use App\Drivers\IElasticSearchDriver;

readonly class ElasticSearchProductRepository implements ProductRepositoryInterface
{
    public function __construct(private IElasticSearchDriver $driver) {}

    public function findById(string $id): Product
    {
        return Product::fromArray($this->driver->findById($id));
    }
}
