<?php

namespace DesignPatterns\Repository;

/**
 * Repositorio específico para productos
 *
 * @extends RepositoryInterface<Product>
 */
interface ProductRepositoryInterface extends RepositoryInterface
{
    /**
     * Encuentra productos por categoría
     *
     * @param string $category
     * @return array<Product>
     */
    public function findByCategory(string $category): array;

    /**
     * Encuentra productos en stock
     *
     * @param int $minStock Stock mínimo requerido
     * @return array<Product>
     */
    public function findInStock(int $minStock = 1): array;

    /**
     * Busca productos por término
     *
     * @param string $term Término de búsqueda (nombre o categoría)
     * @return array<Product>
     */
    public function search(string $term): array;

    /**
     * Encuentra productos por rango de precio
     *
     * @param float $minPrice
     * @param float $maxPrice
     * @return array<Product>
     */
    public function findByPriceRange(float $minPrice, float $maxPrice): array;
}