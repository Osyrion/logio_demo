<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Drivers\IMySQLDriver;

readonly class MySQLProductRepository implements ProductRepositoryInterface
{
    public function __construct(private IMySQLDriver $driver) {}

    public function findById(string $id): array
    {
        return $this->driver->findProduct($id);
    }
}
