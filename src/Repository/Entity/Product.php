<?php

namespace DesignPatterns\Repository\Entity;

/**
 * Entidad Product
 */
class Product
{
    public function __construct(
        public ?int $id,
        public string $name,
        public float $price,
        public string $category,
        public int $stock,
        public \DateTimeImmutable $createdAt
    ) {
    }

    /**
     * Crea un nuevo producto sin ID
     *
     * @param string $name
     * @param float $price
     * @param string $category
     * @param int $stock
     * @return self
     */
    public static function create(
        string $name,
        float $price,
        string $category,
        int $stock
    ): self {
        return new self(
            id: null,
            name: $name,
            price: $price,
            category: $category,
            stock: $stock,
            createdAt: new \DateTimeImmutable()
        );
    }

    /**
     * Crea una copia con nuevo ID (para after insert)
     *
     * @param int $id
     * @return self
     */
    public function withId(int $id): self
    {
        return new self(
            id: $id,
            name: $this->name,
            price: $this->price,
            category: $this->category,
            stock: $this->stock,
            createdAt: $this->createdAt
        );
    }

    /**
     * Verifica si el producto está en stock
     *
     * @return bool
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
