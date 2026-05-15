<?php

declare(strict_types=1);

namespace App\Contracts;

interface ProductCounterInterface
{
    /** Atomically increment the hit counter for a product. */
    public function increment(string $id): void;

    /** Return current hit count (useful for debugging / admin endpoints). */
    public function getCount(string $id): int;
}
