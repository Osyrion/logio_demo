<?php

declare(strict_types=1);

namespace App\Drivers;

use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\MissingParameterException;
use Elastic\Elasticsearch\Exception\ServerResponseException;

class ElasticSearchDriver implements IElasticSearchDriver
{
    private const string INDEX = 'products';

    public function __construct(private readonly Client $client) {}

    /**
     * @throws ServerResponseException
     * @throws ClientResponseException
     * @throws MissingParameterException
     */
    public function findById(string $id): array
    {
        $response = $this->client->get([
            'index' => self::INDEX,
            'id'    => $id,
        ]);

        return $response['_source'] ?? [];
    }
}
