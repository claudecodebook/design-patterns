<?php

declare(strict_types=1);

namespace DesignPatterns\Repository;

use DesignPatterns\Repository\Entity\Product;

/**
 * Interfaz genérica de repositorio
 *
 * @template T
 */
interface RepositoryInterface
{
    /**
     * Encuentra una entidad por su ID
     *
     * @param int|string $id
     * @return T|null
     */
    public function find(int|string $id): ?object;

    /**
     * Encuentra todas las entidades
     *
     * @return array<T>
     */
    public function findAll(): array;

    /**
     * Guarda una entidad
     *
     * @param object $entity
     * @return T La entidad guardada
     */
    public function save(object $entity): object;

    /**
     * Elimina una entidad
     *
     * @param object $entity
     * @return bool
     */
    public function delete(object $entity): bool;

    /**
     * Cuenta el total de entidades
     *
     * @return int
     */
    public function count(): int;
}