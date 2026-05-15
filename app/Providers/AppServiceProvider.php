<?php

declare(strict_types=1);

namespace App\Providers;

use App\Cache\RedisProductCache;
use App\Contracts\ProductCacheInterface;
use App\Contracts\ProductCounterInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Counter\RedisProductCounter;
use App\Drivers\ElasticSearchDriver;
use App\Drivers\IElasticSearchDriver;
use App\Drivers\IMySQLDriver;
use App\Drivers\MySQLDriver;
use App\Repositories\ElasticSearchProductRepository;
use App\Repositories\MySQLProductRepository;
use Elastic\Elasticsearch\ClientBuilder;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->bindCache();
        $this->bindCounter();
        $this->bindDrivers();
        $this->bindRepository();
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function bindCache(): void
    {
        // To swap the cache backend, change only this binding.
        // e.g. FilesystemProductCache, MemcachedProductCache …
        $this->app->bind(ProductCacheInterface::class, RedisProductCache::class);
    }

    private function bindCounter(): void
    {
        // To swap the counter storage, change only this binding.
        // e.g. DatabaseProductCounter, KafkaProductCounter …
        $this->app->bind(ProductCounterInterface::class, RedisProductCounter::class);
    }

    private function bindDrivers(): void
    {
        $this->app->bind(IElasticSearchDriver::class, function (): IElasticSearchDriver {
            $client = ClientBuilder::create()
                ->setHosts([config('services.elasticsearch.host', 'http://elasticsearch:9200')])
                ->build();

            return new ElasticSearchDriver($client);
        });

        $this->app->bind(IMySQLDriver::class, MySQLDriver::class);
    }

    private function bindRepository(): void
    {
        // Switch between ElasticSearch and MySQL by setting PRODUCT_DRIVER in .env
        $this->app->bind(ProductRepositoryInterface::class, function ($app): ProductRepositoryInterface {
            return match (config('product.driver')) {
                'mysql' => $app->make(MySQLProductRepository::class),
                default => $app->make(ElasticSearchProductRepository::class),
            };
        });
    }
}
