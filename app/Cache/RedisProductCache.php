<?php

declare(strict_types=1);

namespace App\Cache;

use App\Contracts\ProductCacheInterface;
use App\DTO\Product;
use Illuminate\Support\Facades\Redis;

/**
 * Redis-backed product cache.
 *
 * Swap for a different implementation (Memcached, APCu, …) by binding
 * a different class to ProductCacheInterface in AppServiceProvider —
 * no other code changes needed.
 */
class RedisProductCache implements ProductCacheInterface
{
    private const string KEY_PREFIX = 'product:cache:';

    public function has(string $id): bool
    {
        return (bool) Redis::exists(self::KEY_PREFIX . $id);
    }

    public function get(string $id): ?Product
    {
        $raw = Redis::get(self::KEY_PREFIX . $id);

        return $raw !== null ? Product::fromArray(json_decode($raw, true)) : null;
    }

    public function set(string $id, Product $product): void
    {
        // Infinite TTL as per spec — no expiry set
        Redis::set(self::KEY_PREFIX . $id, json_encode($product));
    }
}
