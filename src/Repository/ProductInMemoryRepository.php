<?php

namespace DesignPatterns\Repository;


use DesignPatterns\Repository\Entity\Product;

/**
 * Implementación en memoria del repositorio de productos
 * Útil para testing y desarrollo
 */
class ProductInMemoryRepository implements ProductRepositoryInterface
{
    /** @var array<int, Product> */
    private array $products = [];

    private int $nextId = 1;

    public function find(int|string $id): ?Product
    {
        return $this->products[(int)$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->products);
    }

    public function save(object $entity): Product
    {
        assert($entity instanceof Product);

        if ($entity->id === null) {
            // Insertar nuevo producto
            $newProduct = $entity->withId($this->nextId++);
            $this->products[$newProduct->id] = $newProduct;
            return $newProduct;
        }

        // Actualizar producto existente
        $this->products[$entity->id] = $entity;
        return $entity;
    }

    public function delete(object $entity): bool
    {
        assert($entity instanceof Product);

        if ($entity->id === null || !isset($this->products[$entity->id])) {
            return false;
        }

        unset($this->products[$entity->id]);
        return true;
    }

    public function count(): int
    {
        return count($this->products);
    }

    public function findByCategory(string $category): array
    {
        return array_values(array_filter(
            $this->products,
            fn(Product $p) => $p->category === $category
        ));
    }

    public function findInStock(int $minStock = 1): array
    {
        return array_values(array_filter(
            $this->products,
            fn(Product $p) => $p->stock >= $minStock
        ));
    }

    public function search(string $term): array
    {
        $term = strtolower($term);

        return array_values(array_filter(
            $this->products,
            fn(Product $p) =>
                str_contains(strtolower($p->name), $term) ||
                str_contains(strtolower($p->category), $term)
        ));
    }

    public function findByPriceRange(float $minPrice, float $maxPrice): array
    {
        return array_values(array_filter(
            $this->products,
            fn(Product $p) => $p->price >= $minPrice && $p->price <= $maxPrice
        ));
    }

    /**
     * Limpia todos los productos (útil para testing)
     *
     * @return void
     */
    public function clear(): void
    {
        $this->products = [];
        $this->nextId = 1;
    }
}
