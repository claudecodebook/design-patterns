# Prompts para Repository Pattern

## Prompt inicial básico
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

## Prompt de refinamiento - Búsquedas avanzadas
```
El repositorio anterior está bien, pero necesito añadir:

1. Método findByPriceRange(float $min, float $max)
2. Método findByMultipleCriteria(array $criteria) más flexible
3. Soporte para paginación en findAll()
4. Ordenamiento configurable en los métodos find

Mantén la estructura actual y agrega estas funcionalidades.
```

## Prompt de refinamiento - Testing
```
Genera tests PHPUnit para ambas implementaciones del repositorio.
Incluye tests para:
- CRUD completo (crear, leer, actualizar, eliminar)
- Métodos de búsqueda específicos
- Casos edge (producto no encontrado, datos inválidos)
- Verificar que InMemory y PDO tienen mismo comportamiento

Usa PHPUnit 10 con tipos estrictos y mocks apropiados para PDO.
```

## Prompt para migraciones
```
Genera el script SQL de migración para crear la tabla products 
compatible con el repositorio anterior. 

Requisitos:
- MySQL 8.0+
- Índices apropiados para las búsquedas implementadas
- Constraints de integridad
- Timestamps automáticos
- Algunos datos de ejemplo (seeds)
```

## Prompt para uso con DI
```
Muestra cómo usar el ProductRepository con Dependency Injection en:

1. Un OrderService que necesita buscar productos
2. Un ProductController que gestiona endpoints REST
3. Configuración de un contenedor DI simple
4. Cómo inyectar la implementación correcta según el entorno (prod vs test)

PHP 8.2, sin frameworks específicos.
```

## Prompt para optimización
```
Revisa el código del ProductPDORepository y sugiere optimizaciones para:
1. Reducir consultas duplicadas
2. Implementar caching de resultados frecuentes
3. Mejorar performance con prepared statements reutilizados
4. Añadir lazy loading opcional

Mantén la claridad y simplicidad del código existente.
```

## Prompt para documentación
```
Genera documentación completa para el sistema de repositorios que incluya:
1. Diagrama de clases en formato Mermaid
2. Guía de uso paso a paso con ejemplos
3. Cuándo usar PDO vs InMemory
4. Cómo crear nuevos repositorios siguiendo el mismo patrón
5. Best practices y errores comunes a evitar

Formato Markdown profesional.
```

## Tips para mejores prompts

### ✅ Buenos prompts
- Especifican la versión de PHP y características a usar
- Incluyen detalles sobre la entidad del dominio
- Mencionan requisitos de persistencia específicos
- Piden tanto implementación real como testeable
- Especifican tipos de búsquedas necesarias

### ❌ Prompts a evitar
- "Crea un repository genérico" (sin contexto de dominio)
- Sin especificar tecnología de persistencia
- No mencionar necesidades de testing
- Pedir solo código sin estructura de interfaces
- No definir métodos de búsqueda específicos del negocio