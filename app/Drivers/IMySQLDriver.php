<?php

declare(strict_types=1);

namespace App\Drivers;

/**
 * Provided by the company (as per assignment spec).
 */
interface IMySQLDriver
{
    public function findProduct(string $id): array;
}
