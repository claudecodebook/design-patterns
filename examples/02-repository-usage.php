<?php

use DesignPatterns\Repository\Entity\Product;
use DesignPatterns\Repository\ProductInMemoryRepository;
use DesignPatterns\Repository\ProductPDORepository;

require __DIR__ . '/../vendor/autoload.php';

// 1. Usando repositorio en memoria (testing)
$memoryRepo = new ProductInMemoryRepository();

$product1 = Product::create('Laptop HP', 899.99, 'Electronics', 15);
$product2 = Product::create('Mouse Logitech', 29.99, 'Electronics', 50);
$product3 = Product::create('Desk Chair', 199.99, 'Furniture', 0);

$memoryRepo->save($product1);
$memoryRepo->save($product2);
$memoryRepo->save($product3);

echo "Productos en stock: " . count($memoryRepo->findInStock()) . "\n";
echo "Productos de Electronics: " . count($memoryRepo->findByCategory('Electronics')) . "\n";

// 2. Usando repositorio PDO (producción)
$pdo = new \PDO('mysql:host=localhost;dbname=db_claude_code_book', 'username', 'change_me!');
$pdoRepo = new ProductPDORepository($pdo);

// Mismo código, diferente implementación
$savedProduct = $pdoRepo->save($product1);
$foundProducts = $pdoRepo->search('laptop');

$inStockProducts = $pdoRepo->findInStock();
