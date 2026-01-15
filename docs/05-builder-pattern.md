# Builder Pattern: Construcción Fluida de Queries

## 🎯 Problema a resolver

Necesitamos construir queries SQL complejas de forma programática:
- SELECT con múltiples columnas
- WHERE con condiciones dinámicas
- JOIN entre tablas
- GROUP BY y HAVING
- ORDER BY y paginación (LIMIT/OFFSET)
- Protección contra SQL injection

Construir queries con concatenación de strings es propenso a errores, difícil de mantener y peligroso desde el punto de vista de seguridad.

## 💡 Solución con Builder Pattern

El patrón Builder permite construir objetos complejos paso a paso con una interfaz fluida (method chaining). Para queries SQL, nos permite componerlas de forma segura, legible y mantenible.

## 📝 Prompt usado con Claude Code
```
Implementa el patrón Builder para construir queries SQL de forma fluida y segura.

Features requeridas:
- SELECT, WHERE, JOIN, GROUP BY, HAVING, ORDER BY, LIMIT/OFFSET
- Soporte para prepared statements (binding automático de parámetros)
- Validación de estructura SQL
- Métodos encadenables (fluent interface)
- Protección contra SQL injection
- Método toSql() para obtener la query final
- Método execute() para ejecutar con PDO

Usa PHP 8.2 con tipos estrictos y readonly properties donde sea apropiado.
```

## 🏗️ Estructura de archivos
```
src/Builder/
├── QueryBuilder.php        # Builder principal para queries SQL
├── EmailBuilder.php        # Builder para emails (ejemplo adicional)
└── ReportBuilder.php       # Builder para reportes (ejemplo adicional)
```

## 🔍 Código clave

Ver implementación completa en:
- [QueryBuilder.php](../src/Builder/QueryBuilder.php)
- [EmailBuilder.php](../src/Builder/EmailBuilder.php)
- [ReportBuilder.php](../src/Builder/ReportBuilder.php)

## 🧪 Testing
```bash
# Todos los tests de builder
vendor/bin/phpunit tests/Unit/Builder/

# Test específico
vendor/bin/phpunit tests/Unit/Builder/QueryBuilderTest.php
```

## 📊 Ejemplo de uso
```php
use App\Builder\QueryBuilder;

$pdo = new PDO('mysql:host=localhost;dbname=myapp', 'user', 'pass');

// Construcción fluida de query compleja
$results = (new QueryBuilder())
    ->select('users.name', 'users.email', 'orders.total')
    ->from('users')
    ->join('orders', 'orders.user_id = users.id')
    ->where('users.status', '=', 'active')
    ->where('orders.total', '>', 100)
    ->groupBy('users.id')
    ->having('COUNT(orders.id)', '>', 5)
    ->orderBy('orders.total', 'DESC')
    ->limit(10)
    ->offset(20)
    ->execute($pdo);

// Query generada con parámetros seguros:
// SELECT users.name, users.email, orders.total 
// FROM users 
// INNER JOIN orders ON orders.user_id = users.id 
// WHERE users.status = :status_1 AND orders.total > :total_1 
// GROUP BY users.id 
// HAVING COUNT(orders.id) > :count_1 
// ORDER BY orders.total DESC 
// LIMIT 10 OFFSET 20
```

Ver ejemplo completo en [examples/05-builder-usage.php](../examples/05-builder-usage.php)

## 🎓 Lecciones aprendidas

1. **Fluent Interface**: Method chaining hace el código más legible
2. **Seguridad**: Prepared statements automáticos previenen SQL injection
3. **Validación**: Detección temprana de queries inválidas
4. **Testabilidad**: Fácil testear sin ejecutar queries reales
5. **Separación de responsabilidades**: Construcción separada de ejecución

## 🔄 Ventajas vs SQL manual

| Aspecto | SQL Manual | QueryBuilder |
|---------|-----------|--------------|
| Legibilidad | ⚠️ Media | ✅ Alta |
| Seguridad | ❌ Propensa a injection | ✅ Segura |
| Mantenibilidad | ❌ Difícil | ✅ Fácil |
| Validación | ❌ En runtime | ✅ Durante construcción |
| Testabilidad | ⚠️ Media | ✅ Alta |
| Performance | ✅ Óptima | ✅ Similar |

## 🔄 Evolución con Claude Code

1. **Primera iteración**: SELECT, FROM, WHERE básicos
2. **Segunda iteración**: JOIN, GROUP BY, ORDER BY
3. **Tercera iteración**: Prepared statements y binding automático
4. **Cuarta iteración**: Validaciones y manejo de errores
5. **Quinta iteración**: Subqueries y UNION

## 📚 Referencias

- [Builder Pattern - Refactoring Guru](https://refactoring.guru/design-patterns/builder)
- [Fluent Interface - Martin Fowler](https://martinfowler.com/bliki/FluentInterface.html)
- [SQL Injection Prevention](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html)