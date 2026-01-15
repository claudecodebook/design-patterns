# Repository Pattern: Abstracción de Persistencia

## 🎯 Problema a resolver

Necesitamos gestionar productos en una base de datos con:
- Operaciones CRUD (crear, leer, actualizar, eliminar)
- Búsquedas específicas (por categoría, por stock, búsqueda de texto)
- Capacidad de cambiar la implementación de persistencia
- Testing sin depender de base de datos real

La lógica de acceso a datos está mezclada con la lógica de negocio, dificultando el mantenimiento y testing.

## 💡 Solución con Repository Pattern

El patrón Repository proporciona una abstracción sobre la capa de datos, actuando como una colección en memoria de objetos del dominio. Separa la lógica de negocio de los detalles de persistencia.

## 📝 Prompt usado con Claude Code
```
Implementa el patrón Repository para una entidad Product con estos requisitos:

1. Interfaz RepositoryInterface genérica con métodos CRUD básicos
2. ProductRepositoryInterface extendiendo la genérica
3. Implementación con PDO (ProductPDORepository)
4. Implementación en memoria para testing (ProductInMemoryRepository)
5. Usa PHP 8.2 con readonly properties y tipos union
6. Incluye métodos de búsqueda: findByCategory, findInStock, search

Entity Product tiene: id, name, price, category, stock, created_at
```

## 🏗️ Estructura de archivos
```
src/Repository/
├── RepositoryInterface.php              # Interfaz genérica base
├── ProductRepositoryInterface.php       # Interfaz específica de productos
├── ProductPDORepository.php             # Implementación con PDO
├── ProductInMemoryRepository.php        # Implementación en memoria
└── Entity/
    └── Product.php                      # Entidad de dominio
```

## 🔍 Código clave

Ver implementación completa en:
- [RepositoryInterface.php](../src/Repository/RepositoryInterface.php)
- [ProductRepositoryInterface.php](../src/Repository/ProductRepositoryInterface.php)
- [ProductPDORepository.php](../src/Repository/ProductPDORepository.php)
- [ProductInMemoryRepository.php](../src/Repository/ProductInMemoryRepository.php)
- [Product.php](../src/Repository/Entity/Product.php)

## 🧪 Testing
```bash
# Todos los tests de repositorio
vendor/bin/phpunit tests/Unit/Repository/

# Test específico
vendor/bin/phpunit tests/Unit/Repository/ProductInMemoryRepositoryTest.php
```

## 📊 Ejemplo de uso
```php
use App\Repository\ProductPDORepository;
use App\Entity\Product;

$pdo = new PDO('mysql:host=localhost;dbname=myapp', 'user', 'pass');
$repository = new ProductPDORepository($pdo);

// Crear producto
$product = Product::create('Laptop HP', 899.99, 'Electronics', 15);
$saved = $repository->save($product);

// Buscar por categoría
$electronics = $repository->findByCategory('Electronics');

// Buscar productos en stock
$available = $repository->findInStock(1);
```

Ver ejemplo completo en [examples/02-repository-usage.php](../examples/02-repository-usage.php)

## 🎓 Lecciones aprendidas

1. **Separación de responsabilidades**: La lógica de negocio no conoce detalles de persistencia
2. **Testabilidad**: Implementación InMemory permite tests rápidos sin base de datos
3. **Flexibilidad**: Cambiar de PDO a otro sistema sin tocar lógica de negocio
4. **Interfaces claras**: Contratos bien definidos entre capas

## 🔄 Evolución con Claude Code

1. **Primera iteración**: Implementación básica con CRUD
2. **Segunda iteración**: Métodos de búsqueda específicos del dominio
3. **Tercera iteración**: Implementación en memoria para testing
4. **Cuarta iteración**: Manejo de transacciones y errores

## 📚 Referencias

- [Repository Pattern - Martin Fowler](https://martinfowler.com/eaaCatalog/repository.html)
- [PHP: The Right Way - Patterns](https://phptherightway.com/)