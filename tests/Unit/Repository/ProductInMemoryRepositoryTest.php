<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Repository;

use DesignPatterns\Repository\Entity\Product;
use DesignPatterns\Repository\ProductInMemoryRepository;
use DesignPatterns\Repository\ProductRepositoryInterface;
use PHPUnit\Framework\TestCase;

/**
 * Tests para ProductInMemoryRepository
 */
class ProductInMemoryRepositoryTest extends TestCase
{
    use ProductRepositoryTestTrait;

    private ProductInMemoryRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new ProductInMemoryRepository();
    }

    protected function getRepository(): ProductRepositoryInterface
    {
        return $this->repository;
    }

    protected function clearRepository(): void
    {
        $this->repository->clear();
    }

    public function testClearRemovesAllProducts(): void
    {
        $this->repository->save(Product::create('Product 1', 10.0, 'Category', 5));
        $this->repository->save(Product::create('Product 2', 20.0, 'Category', 10));
        $this->assertSame(2, $this->repository->count());

        $this->repository->clear();

        $this->assertSame(0, $this->repository->count());
        $this->assertEmpty($this->repository->findAll());
    }

    public function testClearResetsAutoIncrement(): void
    {
        $p1 = $this->repository->save(Product::create('Product 1', 10.0, 'Category', 5));
        $this->assertSame(1, $p1->id);

        $this->repository->clear();

        $p2 = $this->repository->save(Product::create('Product 2', 20.0, 'Category', 10));
        $this->assertSame(1, $p2->id);
    }

    public function testAutoIncrementIdsAreSequential(): void
    {
        $p1 = $this->repository->save(Product::create('Product 1', 10.0, 'Category', 5));
        $p2 = $this->repository->save(Product::create('Product 2', 20.0, 'Category', 10));
        $p3 = $this->repository->save(Product::create('Product 3', 30.0, 'Category', 15));

        $this->assertSame(1, $p1->id);
        $this->assertSame(2, $p2->id);
        $this->assertSame(3, $p3->id);
    }

    public function testSaveDoesNotMutateOriginalProduct(): void
    {
        $original = Product::create('Product', 10.0, 'Category', 5);
        $this->assertNull($original->id);

        $saved = $this->repository->save($original);

        $this->assertNull($original->id, 'Original product should not be mutated');
        $this->assertNotNull($saved->id, 'Saved product should have ID');
    }

    public function testFindAcceptsStringId(): void
    {
        $product = $this->repository->save(Product::create('Product', 10.0, 'Category', 5));

        $found = $this->repository->find((string)$product->id);

        $this->assertNotNull($found);
        $this->assertSame($product->id, $found->id);
    }

    public function testDeleteWithGaps(): void
    {
        $p1 = $this->repository->save(Product::create('Product 1', 10.0, 'Cat', 5));
        $p2 = $this->repository->save(Product::create('Product 2', 20.0, 'Cat', 10));
        $p3 = $this->repository->save(Product::create('Product 3', 30.0, 'Cat', 15));

        $this->repository->delete($p2);

        $this->assertSame(2, $this->repository->count());
        $this->assertNotNull($this->repository->find($p1->id));
        $this->assertNull($this->repository->find($p2->id));
        $this->assertNotNull($this->repository->find($p3->id));
    }

    public function testFindAllReturnsArrayWithNumericKeys(): void
    {
        $this->repository->save(Product::create('Product 1', 10.0, 'Cat', 5));
        $p2 = $this->repository->save(Product::create('Product 2', 20.0, 'Cat', 10));
        $this->repository->save(Product::create('Product 3', 30.0, 'Cat', 15));

        // Delete middle product to create a gap
        $this->repository->delete($p2);

        $all = $this->repository->findAll();

        // Should have sequential numeric keys starting from 0
        $this->assertArrayHasKey(0, $all);
        $this->assertArrayHasKey(1, $all);
        $this->assertArrayNotHasKey(2, $all);
    }

    public function testSearchWithPartialMatch(): void
    {
        $this->repository->save(Product::create('MacBook Pro', 1999.99, 'Electronics', 5));
        $this->repository->save(Product::create('MacBook Air', 1299.99, 'Electronics', 8));
        $this->repository->save(Product::create('iPad Pro', 799.99, 'Electronics', 10));

        $results = $this->repository->search('Mac');

        $this->assertCount(2, $results);
    }

    public function testSearchWithSpecialCharacters(): void
    {
        $this->repository->save(Product::create('Product (Special)', 10.0, 'Cat-1', 5));

        $results = $this->repository->search('(Special)');

        $this->assertCount(1, $results);
        $this->assertSame('Product (Special)', $results[0]->name);
    }

    public function testFindByCategoryWithMultipleCategoriesPresent(): void
    {
        $this->repository->save(Product::create('Laptop', 999.99, 'Electronics', 5));
        $this->repository->save(Product::create('Desk', 299.99, 'Furniture', 10));
        $this->repository->save(Product::create('Pen', 1.99, 'Stationery', 100));
        $this->repository->save(Product::create('Mouse', 29.99, 'Electronics', 20));

        $electronics = $this->repository->findByCategory('Electronics');
        $furniture = $this->repository->findByCategory('Furniture');
        $stationery = $this->repository->findByCategory('Stationery');

        $this->assertCount(2, $electronics);
        $this->assertCount(1, $furniture);
        $this->assertCount(1, $stationery);
    }

    public function testFindInStockWithZeroStock(): void
    {
        $this->repository->save(Product::create('Out', 10.0, 'Cat', 0));
        $this->repository->save(Product::create('In', 20.0, 'Cat', 1));

        $results = $this->repository->findInStock(0);

        $this->assertCount(2, $results);
    }

    public function testFindByPriceRangeWithSameMinMax(): void
    {
        $this->repository->save(Product::create('Exact', 50.0, 'Cat', 5));
        $this->repository->save(Product::create('Below', 49.99, 'Cat', 5));
        $this->repository->save(Product::create('Above', 50.01, 'Cat', 5));

        $results = $this->repository->findByPriceRange(50.0, 50.0);

        $this->assertCount(1, $results);
        $this->assertSame('Exact', $results[0]->name);
    }

    public function testUpdatePreservesId(): void
    {
        $product = $this->repository->save(Product::create('Original', 10.0, 'Cat', 5));
        $originalId = $product->id;

        $updated = new Product(
            id: $product->id,
            name: 'Updated',
            price: 20.0,
            category: 'New Cat',
            stock: 10,
            createdAt: $product->createdAt
        );
        $this->repository->save($updated);

        $found = $this->repository->find($originalId);
        $this->assertNotNull($found);
        $this->assertSame($originalId, $found->id);
        $this->assertSame('Updated', $found->name);
    }
}
