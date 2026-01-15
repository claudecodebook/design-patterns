<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Repository;

use DesignPatterns\Repository\Entity\Product;
use DesignPatterns\Repository\ProductRepositoryInterface;

/**
 * Trait con tests compartidos para todas las implementaciones de ProductRepository
 * Garantiza que todas las implementaciones tienen el mismo comportamiento
 */
trait ProductRepositoryTestTrait
{
    abstract protected function getRepository(): ProductRepositoryInterface;

    abstract protected function clearRepository(): void;

    public function testSaveNewProductReturnsProductWithId(): void
    {
        $repo = $this->getRepository();
        $product = Product::create('Laptop', 999.99, 'Electronics', 5);

        $saved = $repo->save($product);

        $this->assertNotNull($saved->id);
        $this->assertSame('Laptop', $saved->name);
        $this->assertSame(999.99, $saved->price);
        $this->assertSame('Electronics', $saved->category);
        $this->assertSame(5, $saved->stock);
    }

    public function testFindReturnsProductById(): void
    {
        $repo = $this->getRepository();
        $product = Product::create('Mouse', 29.99, 'Electronics', 10);
        $saved = $repo->save($product);

        $found = $repo->find($saved->id);

        $this->assertNotNull($found);
        $this->assertSame($saved->id, $found->id);
        $this->assertSame('Mouse', $found->name);
        $this->assertSame(29.99, $found->price);
    }

    public function testFindReturnsNullForNonExistentProduct(): void
    {
        $repo = $this->getRepository();

        $found = $repo->find(99999);

        $this->assertNull($found);
    }

    public function testFindAllReturnsAllProducts(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Product 1', 10.0, 'Cat1', 5));
        $repo->save(Product::create('Product 2', 20.0, 'Cat2', 10));
        $repo->save(Product::create('Product 3', 30.0, 'Cat1', 15));

        $all = $repo->findAll();

        $this->assertCount(3, $all);
    }

    public function testFindAllReturnsEmptyArrayWhenNoProducts(): void
    {
        $repo = $this->getRepository();

        $all = $repo->findAll();

        $this->assertIsArray($all);
        $this->assertEmpty($all);
    }

    public function testUpdateExistingProduct(): void
    {
        $repo = $this->getRepository();
        $product = Product::create('Keyboard', 49.99, 'Electronics', 8);
        $saved = $repo->save($product);

        $updated = new Product(
            id: $saved->id,
            name: 'Gaming Keyboard',
            price: 79.99,
            category: 'Gaming',
            stock: 12,
            createdAt: $saved->createdAt
        );
        $repo->save($updated);

        $found = $repo->find($saved->id);
        $this->assertNotNull($found);
        $this->assertSame('Gaming Keyboard', $found->name);
        $this->assertSame(79.99, $found->price);
        $this->assertSame('Gaming', $found->category);
        $this->assertSame(12, $found->stock);
    }

    public function testDeleteRemovesProduct(): void
    {
        $repo = $this->getRepository();
        $product = Product::create('Monitor', 299.99, 'Electronics', 3);
        $saved = $repo->save($product);

        $deleted = $repo->delete($saved);

        $this->assertTrue($deleted);
        $this->assertNull($repo->find($saved->id));
    }

    public function testDeleteReturnsFalseForNonExistentProduct(): void
    {
        $repo = $this->getRepository();
        $product = new Product(
            id: 99999,
            name: 'Non-existent',
            price: 0.0,
            category: 'Test',
            stock: 0,
            createdAt: new \DateTimeImmutable()
        );

        $deleted = $repo->delete($product);

        $this->assertFalse($deleted);
    }

    public function testDeleteReturnsFalseForProductWithoutId(): void
    {
        $repo = $this->getRepository();
        $product = Product::create('No ID Product', 10.0, 'Test', 1);

        $deleted = $repo->delete($product);

        $this->assertFalse($deleted);
    }

    public function testCountReturnsNumberOfProducts(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('P1', 10.0, 'Cat1', 1));
        $repo->save(Product::create('P2', 20.0, 'Cat2', 2));
        $repo->save(Product::create('P3', 30.0, 'Cat3', 3));

        $count = $repo->count();

        $this->assertSame(3, $count);
    }

    public function testCountReturnsZeroWhenNoProducts(): void
    {
        $repo = $this->getRepository();

        $count = $repo->count();

        $this->assertSame(0, $count);
    }

    public function testFindByCategoryReturnsMatchingProducts(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Laptop', 999.99, 'Electronics', 5));
        $repo->save(Product::create('Desk', 299.99, 'Furniture', 10));
        $repo->save(Product::create('Mouse', 29.99, 'Electronics', 15));
        $repo->save(Product::create('Chair', 199.99, 'Furniture', 8));

        $electronics = $repo->findByCategory('Electronics');

        $this->assertCount(2, $electronics);
        foreach ($electronics as $product) {
            $this->assertSame('Electronics', $product->category);
        }
    }

    public function testFindByCategoryReturnsEmptyArrayForNonExistentCategory(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Product', 10.0, 'Category1', 5));

        $result = $repo->findByCategory('NonExistent');

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testFindInStockReturnsProductsWithMinimumStock(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Low Stock', 10.0, 'Test', 2));
        $repo->save(Product::create('Medium Stock', 20.0, 'Test', 10));
        $repo->save(Product::create('High Stock', 30.0, 'Test', 50));
        $repo->save(Product::create('Out of Stock', 40.0, 'Test', 0));

        $inStock = $repo->findInStock(10);

        $this->assertCount(2, $inStock);
        foreach ($inStock as $product) {
            $this->assertGreaterThanOrEqual(10, $product->stock);
        }
    }

    public function testFindInStockDefaultsToMinimumOne(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('In Stock', 10.0, 'Test', 5));
        $repo->save(Product::create('Out of Stock', 20.0, 'Test', 0));

        $inStock = $repo->findInStock();

        $this->assertCount(1, $inStock);
        $this->assertSame('In Stock', $inStock[0]->name);
    }

    public function testFindInStockReturnsEmptyArrayWhenNoProductsMatchCriteria(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Low Stock', 10.0, 'Test', 5));

        $result = $repo->findInStock(100);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testSearchFindsByNameCaseInsensitive(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Gaming Laptop', 1299.99, 'Electronics', 3));
        $repo->save(Product::create('Office Laptop', 899.99, 'Electronics', 5));
        $repo->save(Product::create('Gaming Mouse', 59.99, 'Electronics', 10));

        $results = $repo->search('laptop');

        $this->assertCount(2, $results);
        foreach ($results as $product) {
            $this->assertStringContainsStringIgnoringCase('laptop', $product->name);
        }
    }

    public function testSearchFindsByCategoryCaseInsensitive(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Desk', 299.99, 'Furniture', 5));
        $repo->save(Product::create('Chair', 199.99, 'Furniture', 8));
        $repo->save(Product::create('Laptop', 999.99, 'Electronics', 3));

        $results = $repo->search('FURNITURE');

        $this->assertCount(2, $results);
        foreach ($results as $product) {
            $this->assertSame('Furniture', $product->category);
        }
    }

    public function testSearchReturnsEmptyArrayForNoMatches(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Product', 10.0, 'Category', 5));

        $results = $repo->search('NonExistentTerm');

        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    public function testFindByPriceRangeReturnsProductsInRange(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Cheap', 9.99, 'Test', 5));
        $repo->save(Product::create('Affordable', 49.99, 'Test', 5));
        $repo->save(Product::create('Moderate', 99.99, 'Test', 5));
        $repo->save(Product::create('Expensive', 499.99, 'Test', 5));

        $results = $repo->findByPriceRange(40.0, 100.0);

        $this->assertCount(2, $results);
        foreach ($results as $product) {
            $this->assertGreaterThanOrEqual(40.0, $product->price);
            $this->assertLessThanOrEqual(100.0, $product->price);
        }
    }

    public function testFindByPriceRangeIncludesBoundaryValues(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Min Price', 50.0, 'Test', 5));
        $repo->save(Product::create('Max Price', 100.0, 'Test', 5));
        $repo->save(Product::create('Below Min', 49.99, 'Test', 5));
        $repo->save(Product::create('Above Max', 100.01, 'Test', 5));

        $results = $repo->findByPriceRange(50.0, 100.0);

        $this->assertCount(2, $results);
        $names = array_map(fn($p) => $p->name, $results);
        $this->assertContains('Min Price', $names);
        $this->assertContains('Max Price', $names);
    }

    public function testFindByPriceRangeReturnsEmptyArrayWhenNoMatches(): void
    {
        $repo = $this->getRepository();
        $repo->save(Product::create('Cheap', 10.0, 'Test', 5));
        $repo->save(Product::create('Expensive', 500.0, 'Test', 5));

        $results = $repo->findByPriceRange(100.0, 200.0);

        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    public function testMultipleOperationsInSequence(): void
    {
        $repo = $this->getRepository();

        // Create
        $p1 = $repo->save(Product::create('Product 1', 10.0, 'Category', 5));
        $p2 = $repo->save(Product::create('Product 2', 20.0, 'Category', 10));
        $this->assertSame(2, $repo->count());

        // Read
        $found = $repo->find($p1->id);
        $this->assertNotNull($found);
        $this->assertSame('Product 1', $found->name);

        // Update
        $updated = new Product(
            id: $p1->id,
            name: 'Updated Product 1',
            price: 15.0,
            category: 'New Category',
            stock: 7,
            createdAt: $p1->createdAt
        );
        $repo->save($updated);
        $found = $repo->find($p1->id);
        $this->assertSame('Updated Product 1', $found->name);

        // Delete
        $repo->delete($p2);
        $this->assertSame(1, $repo->count());
        $this->assertNull($repo->find($p2->id));
    }
}
