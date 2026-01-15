<?php

namespace DesignPatterns\Repository;

use DesignPatterns\Repository\Entity\Product;
use Exception;
use PDO;

/**
 * Implementación con PDO del repositorio de productos
 */
class ProductPDORepository implements ProductRepositoryInterface
{
    private const TABLE = 'products';

    public function __construct(
        private readonly PDO $pdo
    ) {
        // Configurar PDO para excepciones
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function find(int|string $id): ?Product
    {
        $stmt = $this->pdo->prepare(
            sprintf('SELECT * FROM %s WHERE id = :id', self::TABLE)
        );

        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            sprintf('SELECT * FROM %s ORDER BY created_at DESC', self::TABLE)
        );

        return array_map(
            fn(array $row) => $this->hydrate($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function save(object $entity): Product
    {
        assert($entity instanceof Product);

        if ($entity->id === null) {
            return $this->insert($entity);
        }

        return $this->update($entity);
    }

    public function delete(object $entity): bool
    {
        assert($entity instanceof Product);

        if ($entity->id === null) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            sprintf('DELETE FROM %s WHERE id = :id', self::TABLE)
        );

        $stmt->execute(['id' => $entity->id]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        $stmt = $this->pdo->query(
            sprintf('SELECT COUNT(*) FROM %s', self::TABLE)
        );

        return (int)$stmt->fetchColumn();
    }

    public function findByCategory(string $category): array
    {
        $stmt = $this->pdo->prepare(
            sprintf('SELECT * FROM %s WHERE category = :category ORDER BY name', self::TABLE)
        );

        $stmt->execute(['category' => $category]);

        return array_map(
            fn(array $row) => $this->hydrate($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function findInStock(int $minStock = 1): array
    {
        $stmt = $this->pdo->prepare(
            sprintf('SELECT * FROM %s WHERE stock >= :min_stock ORDER BY stock DESC', self::TABLE)
        );

        $stmt->execute(['min_stock' => $minStock]);

        return array_map(
            fn(array $row) => $this->hydrate($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function search(string $term): array
    {
        $stmt = $this->pdo->prepare(
            sprintf(
                'SELECT * FROM %s WHERE name LIKE :term OR category LIKE :term ORDER BY name',
                self::TABLE
            )
        );

        $searchTerm = '%' . $term . '%';
        $stmt->execute(['term' => $searchTerm]);

        return array_map(
            fn(array $row) => $this->hydrate($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function findByPriceRange(float $minPrice, float $maxPrice): array
    {
        $stmt = $this->pdo->prepare(
            sprintf(
                'SELECT * FROM %s WHERE price BETWEEN :min_price AND :max_price ORDER BY price',
                self::TABLE
            )
        );

        $stmt->execute([
            'min_price' => $minPrice,
            'max_price' => $maxPrice
        ]);

        return array_map(
            fn(array $row) => $this->hydrate($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    /**
     * Inserta un nuevo producto
     *
     * @param Product $product
     * @return Product
     */
    private function insert(Product $product): Product
    {
        $stmt = $this->pdo->prepare(
            sprintf(
                'INSERT INTO %s (name, price, category, stock, created_at) VALUES (:name, :price, :category, :stock, :created_at)',
                self::TABLE
            )
        );

        $stmt->execute([
            'name' => $product->name,
            'price' => $product->price,
            'category' => $product->category,
            'stock' => $product->stock,
            'created_at' => $product->createdAt->format('Y-m-d H:i:s')
        ]);

        $newId = (int)$this->pdo->lastInsertId();
        return $product->withId($newId);
    }

    /**
     * Actualiza un producto existente
     *
     * @param Product $product
     * @return Product
     */
    private function update(Product $product): Product
    {
        $stmt = $this->pdo->prepare(
            sprintf(
                'UPDATE %s SET name = :name, price = :price, category = :category, stock = :stock WHERE id = :id',
                self::TABLE
            )
        );

        $stmt->execute([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'category' => $product->category,
            'stock' => $product->stock
        ]);

        return $product;
    }

    /**
     * Convierte un array de base de datos a entidad Product
     *
     * @param array<string, mixed> $row
     * @return Product
     * @throws Exception
     */
    private function hydrate(array $row): Product
    {
        return new Product(
            id: (int)$row['id'],
            name: (string)$row['name'],
            price: (float)$row['price'],
            category: (string)$row['category'],
            stock: (int)$row['stock'],
            createdAt: new \DateTimeImmutable($row['created_at'])
        );
    }
}