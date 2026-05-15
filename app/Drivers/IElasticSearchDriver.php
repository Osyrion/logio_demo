<?php

declare(strict_types=1);

namespace App\Drivers;

/**
 * Provided by the company (as per assignment spec).
 * We never write a test double that bypasses this — mock at repository level instead.
 */
interface IElasticSearchDriver
{
    public function findById(string $id): array;
}
