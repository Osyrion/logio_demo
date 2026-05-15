<?php

namespace Database\Seeders;

use Elastic\Elasticsearch\ClientBuilder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    private array $products = [
        ['id' => 'prod-001', 'name' => 'Wireless Headphones', 'description' => 'Over-ear noise cancelling', 'price' => 199.99, 'attributes' => ['color' => 'black', 'weight' => '250g']],
        ['id' => 'prod-002', 'name' => 'Mechanical Keyboard', 'description' => 'TKL layout, Cherry MX switches', 'price' => 129.00, 'attributes' => ['color' => 'white', 'layout' => 'TKL']],
        ['id' => 'prod-003', 'name' => 'USB-C Hub',           'description' => '7-in-1 multiport adapter',    'price' => 49.90,  'attributes' => ['ports' => 7]],
        ['id' => 'prod-004', 'name' => 'Ergonomic Mouse',     'description' => 'Vertical design, 6 buttons',  'price' => 69.00,  'attributes' => ['dpi' => 1600]],
        ['id' => 'prod-005', 'name' => '4K Monitor',          'description' => '27" IPS panel, 144Hz',        'price' => 599.00, 'attributes' => ['resolution' => '3840x2160', 'hz' => 144]],
    ];

    public function run(): void
    {
        // ── MySQL ─────────────────────────────────────────────────────────────
        foreach ($this->products as $product) {
            DB::table('products')->updateOrInsert(
                ['id' => $product['id']],
                array_merge($product, [
                    'attributes'  => json_encode($product['attributes']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('MySQL: ' . count($this->products) . ' products seeded.');

        // ── Elasticsearch ─────────────────────────────────────────────────────
        try {
            $client = ClientBuilder::create()
                ->setHosts([config('services.elasticsearch.host', 'http://elasticsearch:9200')])
                ->build();

            foreach ($this->products as $product) {
                $client->index([
                    'index' => 'products',
                    'id'    => $product['id'],
                    'body'  => $product,
                ]);
            }

            $this->command->info('Elasticsearch: ' . count($this->products) . ' products indexed.');
        } catch (\Throwable $e) {
            $this->command->warn('Elasticsearch seeding skipped: ' . $e->getMessage());
        }
    }
}
