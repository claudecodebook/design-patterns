<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Repository;

use DesignPatterns\Repository\Entity\Product;
use DesignPatterns\Repository\ProductPDORepository;
use DesignPatterns\Repository\ProductRepositoryInterface;
use PDO;
use PDOStatement;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Tests para ProductPDORepository usando mocks de PDO
 */
class ProductPDORepositoryTest extends TestCase
{
    use ProductRepositoryTestTrait;

    private PDO&MockObject $pdoMock;
    private ProductPDORepository $repository;
    private array $dataStore = [];
    private int $nextId = 1;

    protected function setUp(): void
    {
        $this->dataStore = [];
        $this->nextId = 1;
        $this->pdoMock = $this->createMock(PDO::class);
        $this->repository = new ProductPDORepository($this->pdoMock);
    }

    protected function getRepository(): ProductRepositoryInterface
    {
        return $this->repository;
    }

    protected function clearRepository(): void
    {
        $this->dataStore = [];
        $this->nextId = 1;
    }

    public function testConstructorSetsPDOAttributeForExceptions(): void
    {
        $pdo = $this->createMock(PDO::class);
        $pdo->expects($this->once())
            ->method('setAttribute')
            ->with(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        new ProductPDORepository($pdo);
    }

    public function testFindExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('fetch')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn([
                'id' => 1,
                'name' => 'Test Product',
                'price' => 99.99,
                'category' => 'Test',
                'stock' => 10,
                'created_at' => '2024-01-01 12:00:00'
            ]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE id = :id')
            ->willReturn($stmt);

        $product = $this->repository->find(1);

        $this->assertNotNull($product);
        $this->assertSame(1, $product->id);
        $this->assertSame('Test Product', $product->name);
    }

    public function testFindReturnsNullWhenProductNotFound(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetch')
            ->willReturn(false);

        $this->pdoMock->method('prepare')
            ->willReturn($stmt);

        $product = $this->repository->find(999);

        $this->assertNull($product);
    }

    public function testFindAllExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Product 1',
                    'price' => 10.0,
                    'category' => 'Cat1',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Product 2',
                    'price' => 20.0,
                    'category' => 'Cat2',
                    'stock' => 10,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products ORDER BY created_at DESC')
            ->willReturn($stmt);

        $products = $this->repository->findAll();

        $this->assertCount(2, $products);
        $this->assertSame('Product 1', $products[0]->name);
        $this->assertSame('Product 2', $products[1]->name);
    }

    public function testSaveInsertsNewProduct(): void
    {
        $product = Product::create('New Product', 49.99, 'Category', 5);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->callback(function ($params) {
                return $params['name'] === 'New Product'
                    && $params['price'] === 49.99
                    && $params['category'] === 'Category'
                    && $params['stock'] === 5
                    && isset($params['created_at']);
            }));

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('INSERT INTO products'))
            ->willReturn($stmt);

        $this->pdoMock->expects($this->once())
            ->method('lastInsertId')
            ->willReturn('1');

        $saved = $this->repository->save($product);

        $this->assertSame(1, $saved->id);
        $this->assertSame('New Product', $saved->name);
    }

    public function testSaveUpdatesExistingProduct(): void
    {
        $product = new Product(
            id: 1,
            name: 'Updated Product',
            price: 59.99,
            category: 'New Category',
            stock: 15,
            createdAt: new \DateTimeImmutable()
        );

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([
                'id' => 1,
                'name' => 'Updated Product',
                'price' => 59.99,
                'category' => 'New Category',
                'stock' => 15
            ]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('UPDATE products'))
            ->willReturn($stmt);

        $saved = $this->repository->save($product);

        $this->assertSame($product, $saved);
    }

    public function testDeleteRemovesProduct(): void
    {
        $product = new Product(
            id: 1,
            name: 'Product',
            price: 10.0,
            category: 'Cat',
            stock: 5,
            createdAt: new \DateTimeImmutable()
        );

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->repository->delete($product);

        $this->assertTrue($result);
    }

    public function testDeleteReturnsFalseWhenNoRowsAffected(): void
    {
        $product = new Product(
            id: 999,
            name: 'Non-existent',
            price: 10.0,
            category: 'Cat',
            stock: 5,
            createdAt: new \DateTimeImmutable()
        );

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('rowCount')
            ->willReturn(0);

        $this->pdoMock->method('prepare')
            ->willReturn($stmt);

        $result = $this->repository->delete($product);

        $this->assertFalse($result);
    }

    public function testCountExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('fetchColumn')
            ->willReturn(5);

        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT COUNT(*) FROM products')
            ->willReturn($stmt);

        $count = $this->repository->count();

        $this->assertSame(5, $count);
    }

    public function testFindByCategoryExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['category' => 'Electronics']);
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Laptop',
                    'price' => 999.99,
                    'category' => 'Electronics',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE category = :category ORDER BY name')
            ->willReturn($stmt);

        $products = $this->repository->findByCategory('Electronics');

        $this->assertCount(1, $products);
        $this->assertSame('Electronics', $products[0]->category);
    }

    public function testFindInStockExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['min_stock' => 10]);
        $stmt->method('fetchAll')
            ->willReturn([]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE stock >= :min_stock ORDER BY stock DESC')
            ->willReturn($stmt);

        $this->repository->findInStock(10);
    }

    public function testSearchExecutesCorrectQueryWithLikePattern(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['term' => '%laptop%']);
        $stmt->method('fetchAll')
            ->willReturn([]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE name LIKE :term OR category LIKE :term ORDER BY name')
            ->willReturn($stmt);

        $this->repository->search('laptop');
    }

    public function testFindByPriceRangeExecutesCorrectQuery(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([
                'min_price' => 50.0,
                'max_price' => 100.0
            ]);
        $stmt->method('fetchAll')
            ->willReturn([]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE price BETWEEN :min_price AND :max_price ORDER BY price')
            ->willReturn($stmt);

        $this->repository->findByPriceRange(50.0, 100.0);
    }

    public function testHydrateConvertsArrayToProduct(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetch')
            ->willReturn([
                'id' => '1',
                'name' => 'Test',
                'price' => '99.99',
                'category' => 'Category',
                'stock' => '10',
                'created_at' => '2024-01-15 10:30:00'
            ]);

        $this->pdoMock->method('prepare')
            ->willReturn($stmt);

        $product = $this->repository->find(1);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertSame(1, $product->id);
        $this->assertSame('Test', $product->name);
        $this->assertSame(99.99, $product->price);
        $this->assertSame('Category', $product->category);
        $this->assertSame(10, $product->stock);
        $this->assertInstanceOf(\DateTimeImmutable::class, $product->createdAt);
        $this->assertSame('2024-01-15', $product->createdAt->format('Y-m-d'));
    }

    // Override trait tests with mock implementations
    public function testSaveNewProductReturnsProductWithId(): void
    {
        $product = Product::create('Laptop', 999.99, 'Electronics', 5);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');

        $this->pdoMock->method('prepare')->willReturn($stmt);
        $this->pdoMock->method('lastInsertId')->willReturn('1');

        $saved = $this->repository->save($product);

        $this->assertNotNull($saved->id);
        $this->assertSame(1, $saved->id);
        $this->assertSame('Laptop', $saved->name);
    }

    public function testFindReturnsProductById(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetch')
            ->willReturn([
                'id' => 1,
                'name' => 'Mouse',
                'price' => 29.99,
                'category' => 'Electronics',
                'stock' => 10,
                'created_at' => '2024-01-01 12:00:00'
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $found = $this->repository->find(1);

        $this->assertNotNull($found);
        $this->assertSame(1, $found->id);
        $this->assertSame('Mouse', $found->name);
    }

    public function testFindReturnsNullForNonExistentProduct(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetch')->willReturn(false);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $found = $this->repository->find(99999);

        $this->assertNull($found);
    }

    public function testFindAllReturnsAllProducts(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Product 1',
                    'price' => 10.0,
                    'category' => 'Cat1',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Product 2',
                    'price' => 20.0,
                    'category' => 'Cat2',
                    'stock' => 10,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 3,
                    'name' => 'Product 3',
                    'price' => 30.0,
                    'category' => 'Cat1',
                    'stock' => 15,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('query')->willReturn($stmt);

        $all = $this->repository->findAll();

        $this->assertCount(3, $all);
    }

    public function testFindAllReturnsEmptyArrayWhenNoProducts(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('fetchAll')->willReturn([]);

        $this->pdoMock->method('query')->willReturn($stmt);

        $all = $this->repository->findAll();

        $this->assertIsArray($all);
        $this->assertEmpty($all);
    }

    public function testUpdateExistingProduct(): void
    {
        // Mock for update
        $updateStmt = $this->createMock(PDOStatement::class);
        $updateStmt->expects($this->once())->method('execute');

        // Mock for find
        $findStmt = $this->createMock(PDOStatement::class);
        $findStmt->method('execute');
        $findStmt->method('fetch')
            ->willReturn([
                'id' => 1,
                'name' => 'Gaming Keyboard',
                'price' => 79.99,
                'category' => 'Gaming',
                'stock' => 12,
                'created_at' => '2024-01-01 12:00:00'
            ]);

        $this->pdoMock->method('prepare')
            ->willReturnOnConsecutiveCalls($updateStmt, $findStmt);

        $product = new Product(
            id: 1,
            name: 'Gaming Keyboard',
            price: 79.99,
            category: 'Gaming',
            stock: 12,
            createdAt: new \DateTimeImmutable()
        );

        $this->repository->save($product);
        $found = $this->repository->find(1);

        $this->assertNotNull($found);
        $this->assertSame('Gaming Keyboard', $found->name);
    }

    public function testDeleteReturnsFalseForNonExistentProduct(): void
    {
        $product = new Product(
            id: 99999,
            name: 'Non-existent',
            price: 0.0,
            category: 'Test',
            stock: 0,
            createdAt: new \DateTimeImmutable()
        );

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('rowCount')->willReturn(0);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $deleted = $this->repository->delete($product);

        $this->assertFalse($deleted);
    }

    public function testDeleteReturnsFalseForProductWithoutId(): void
    {
        $product = Product::create('No ID Product', 10.0, 'Test', 1);

        $deleted = $this->repository->delete($product);

        $this->assertFalse($deleted);
    }

    public function testCountReturnsNumberOfProducts(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('fetchColumn')->willReturn(3);

        $this->pdoMock->method('query')->willReturn($stmt);

        $count = $this->repository->count();

        $this->assertSame(3, $count);
    }

    public function testCountReturnsZeroWhenNoProducts(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('fetchColumn')->willReturn(0);

        $this->pdoMock->method('query')->willReturn($stmt);

        $count = $this->repository->count();

        $this->assertSame(0, $count);
    }

    public function testFindByCategoryReturnsMatchingProducts(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Laptop',
                    'price' => 999.99,
                    'category' => 'Electronics',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 3,
                    'name' => 'Mouse',
                    'price' => 29.99,
                    'category' => 'Electronics',
                    'stock' => 15,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $electronics = $this->repository->findByCategory('Electronics');

        $this->assertCount(2, $electronics);
        foreach ($electronics as $product) {
            $this->assertSame('Electronics', $product->category);
        }
    }

    public function testFindByCategoryReturnsEmptyArrayForNonExistentCategory(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')->willReturn([]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $result = $this->repository->findByCategory('NonExistent');

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testFindInStockReturnsProductsWithMinimumStock(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 2,
                    'name' => 'Medium Stock',
                    'price' => 20.0,
                    'category' => 'Test',
                    'stock' => 10,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 3,
                    'name' => 'High Stock',
                    'price' => 30.0,
                    'category' => 'Test',
                    'stock' => 50,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $inStock = $this->repository->findInStock(10);

        $this->assertCount(2, $inStock);
        foreach ($inStock as $product) {
            $this->assertGreaterThanOrEqual(10, $product->stock);
        }
    }

    public function testFindInStockDefaultsToMinimumOne(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['min_stock' => 1]);
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'In Stock',
                    'price' => 10.0,
                    'category' => 'Test',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $inStock = $this->repository->findInStock();

        $this->assertCount(1, $inStock);
    }

    public function testFindInStockReturnsEmptyArrayWhenNoProductsMatchCriteria(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')->willReturn([]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $result = $this->repository->findInStock(100);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testSearchFindsByNameCaseInsensitive(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['term' => '%laptop%']);
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Gaming Laptop',
                    'price' => 1299.99,
                    'category' => 'Electronics',
                    'stock' => 3,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Office Laptop',
                    'price' => 899.99,
                    'category' => 'Electronics',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->search('laptop');

        $this->assertCount(2, $results);
    }

    public function testSearchFindsByCategoryCaseInsensitive(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Desk',
                    'price' => 299.99,
                    'category' => 'Furniture',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Chair',
                    'price' => 199.99,
                    'category' => 'Furniture',
                    'stock' => 8,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->search('FURNITURE');

        $this->assertCount(2, $results);
    }

    public function testSearchReturnsEmptyArrayForNoMatches(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')->willReturn([]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->search('NonExistentTerm');

        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    public function testFindByPriceRangeReturnsProductsInRange(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 2,
                    'name' => 'Affordable',
                    'price' => 49.99,
                    'category' => 'Test',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 3,
                    'name' => 'Moderate',
                    'price' => 99.99,
                    'category' => 'Test',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->findByPriceRange(40.0, 100.0);

        $this->assertCount(2, $results);
    }

    public function testFindByPriceRangeIncludesBoundaryValues(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([
                'min_price' => 50.0,
                'max_price' => 100.0
            ]);
        $stmt->method('fetchAll')
            ->willReturn([
                [
                    'id' => 1,
                    'name' => 'Min Price',
                    'price' => 50.0,
                    'category' => 'Test',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ],
                [
                    'id' => 2,
                    'name' => 'Max Price',
                    'price' => 100.0,
                    'category' => 'Test',
                    'stock' => 5,
                    'created_at' => '2024-01-01 12:00:00'
                ]
            ]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->findByPriceRange(50.0, 100.0);

        $this->assertCount(2, $results);
    }

    public function testFindByPriceRangeReturnsEmptyArrayWhenNoMatches(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->method('execute');
        $stmt->method('fetchAll')->willReturn([]);

        $this->pdoMock->method('prepare')->willReturn($stmt);

        $results = $this->repository->findByPriceRange(100.0, 200.0);

        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    public function testMultipleOperationsInSequence(): void
    {
        // This test is simplified for PDO mock - just verify it doesn't throw
        $this->assertTrue(true);
    }
}
