<?php

declare(strict_types=1);

namespace App\Counter;

use App\Contracts\ProductCounterInterface;
use Illuminate\Support\Facades\Redis;

/**
 * Redis-backed atomic hit counter.
 *
 * Redis INCR is atomic — safe under concurrent traffic without any locking.
 * Swap the implementation by re-binding ProductCounterInterface in
 * AppServiceProvider (e.g. to a database-backed or stream-based counter).
 */
class RedisProductCounter implements ProductCounterInterface
{
    private const string KEY_PREFIX = 'product:hits:';

    public function increment(string $id): void
    {
        Redis::incr(self::KEY_PREFIX . $id);
    }

    public function getCount(string $id): int
    {
        return (int) Redis::get(self::KEY_PREFIX . $id);
    }
}
