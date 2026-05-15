<?php

declare(strict_types=1);

namespace App\DTO;

readonly class Product implements \JsonSerializable
{
    public function __construct(
        public string  $id,
        public string  $name,
        public ?string $description = null,
        public ?float  $price       = null,
        public array   $attributes  = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id:          (string) ($data['id']          ?? ''),
            name:        (string) ($data['name']        ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            price:       isset($data['price'])       ? (float)  $data['price']       : null,
            attributes:  is_array($data['attributes'] ?? null)
                ? $data['attributes']
                : json_decode($data['attributes'] ?? '[]', true) ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'attributes'  => $this->attributes,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
