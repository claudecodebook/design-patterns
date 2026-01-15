# Prompts para Builder Pattern

## Prompt inicial básico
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

## Prompt de refinamiento - Validaciones
```
El QueryBuilder funciona bien pero necesita más validaciones:

1. Validar que se llame from() antes de where()
2. Validar que los nombres de columnas y tablas sean válidos
3. Validar operadores permitidos en where() (=, >, <, !=, LIKE, IN, etc.)
4. Lanzar excepciones descriptivas cuando la construcción es inválida
5. Validar que GROUP BY se use con funciones agregadas

Mantén la fluent interface pero añade estas validaciones.
```

## Prompt de refinamiento - Subqueries
```
Necesito soporte para subqueries en el QueryBuilder:

1. Soporte para subquery en WHERE: where('id', 'IN', $subquery)
2. Soporte para subquery en FROM: fromSubquery($subquery, 'alias')
3. Soporte para subquery en SELECT: select($subquery->toSql(), 'total')
4. Los bindings de la subquery deben combinarse con la query principal
5. Validación de subqueries válidas

Ejemplo de uso:
$subquery = (new QueryBuilder())->select('user_id')->from('orders')->where('total', '>', 100);
$query->where('id', 'IN', $subquery);
```

## Prompt de refinamiento - Testing
```
Genera tests PHPUnit completos para el QueryBuilder.
Incluye tests para:
- Construcción básica de SELECT con WHERE
- Method chaining funciona correctamente
- Prepared statements generan placeholders correctos
- Los bindings se mapean correctamente
- JOINs múltiples
- GROUP BY con HAVING
- Queries inválidas lanzan excepciones
- Subqueries funcionan correctamente

Usa PHPUnit 10, mocks para PDO, y verifica el SQL generado.
```

## Prompt para múltiples WHERE
```
Actualmente WHERE solo soporta AND entre condiciones. Mejora esto:

1. Método where() por defecto usa AND
2. Método orWhere() para condiciones con OR
3. Método whereGroup() para agrupar condiciones con paréntesis
4. Soporte para condiciones anidadas complejas

Ejemplo:
$query
    ->where('status', '=', 'active')
    ->whereGroup(function($q) {
        $q->where('age', '>', 18)
          ->orWhere('verified', '=', true);
    });
// WHERE status = 'active' AND (age > 18 OR verified = true)
```

## Prompt para INSERT/UPDATE/DELETE
```
El QueryBuilder solo soporta SELECT. Extiéndelo para:

1. INSERT: insert('users', ['name' => 'John', 'email' => 'john@example.com'])
2. UPDATE: update('users')->set(['name' => 'Jane'])->where('id', '=', 1)
3. DELETE: delete('users')->where('status', '=', 'inactive')
4. INSERT múltiple: insertBatch('users', $arrayOfRows)
5. UPSERT: insertOrUpdate('users', $data, ['email'])

Mantén la fluent interface y prepared statements.
PHP 8.2 con tipos estrictos.
```

## Prompt para agregaciones
```
Añade métodos helper para funciones agregadas comunes:

1. count($column = '*', $alias = 'count')
2. sum($column, $alias = 'total')
3. avg($column, $alias = 'average')
4. min($column, $alias = 'min')
5. max($column, $alias = 'max')

Ejemplo:
$query->select('category')
      ->count('*', 'total_products')
      ->sum('price', 'total_price')
      ->from('products')
      ->groupBy('category');
```

## Prompt para paginación helper
```
Añade un método paginate() que simplifique la paginación:

1. Método paginate($page, $perPage)
2. Retornar array con: data, total, current_page, per_page, last_page
3. Ejecutar dos queries: una para datos, otra para count total
4. Calcular LIMIT y OFFSET automáticamente

Ejemplo:
$result = $query
    ->select('*')
    ->from('users')
    ->where('status', '=', 'active')
    ->paginate(page: 2, perPage: 20);

// Retorna: ['data' => [...], 'total' => 150, 'current_page' => 2, ...]
```

## Prompt para debugging
```
Añade funcionalidades de debugging al QueryBuilder:

1. Método toSqlWithBindings() que muestra la query con valores reales
2. Método explain() que ejecuta EXPLAIN en la query
3. Método dd() (dump and die) que muestra la query y termina ejecución
4. Logging opcional de todas las queries ejecutadas
5. Timing de queries para detectar queries lentas

Útil para desarrollo y debugging, no para producción.
```

## Prompt para documentación
```
Genera documentación completa para el QueryBuilder que incluya:

1. Diagrama de clases en formato Mermaid
2. Todos los métodos disponibles con ejemplos
3. Guía de seguridad (cómo previene SQL injection)
4. Comparación con ORMs populares (pros/cons)
5. Casos de uso comunes con ejemplos
6. Performance tips y optimizaciones
7. Limitaciones conocidas

Formato Markdown profesional con ejemplos ejecutables.
```

## Prompt para EmailBuilder (ejemplo adicional)
```
Crea un EmailBuilder similar al QueryBuilder pero para construir emails:

1. Métodos: to(), cc(), bcc(), subject(), body(), attach()
2. Soporte para HTML y plain text
3. Validación de emails
4. Fluent interface
5. Método send() que use un mailer inyectado
6. Templates opcionales

Ejemplo:
$email = (new EmailBuilder($mailer))
    ->to('user@example.com')
    ->subject('Welcome!')
    ->body('Hello World')
    ->attach('/path/to/file.pdf')
    ->send();

PHP 8.2 con tipos estrictos.
```

## Tips para mejores prompts

### ✅ Buenos prompts
- Especifican el dominio del problema (SQL, emails, reportes)
- Mencionan fluent interface explícitamente
- Piden validaciones desde el inicio
- Consideran seguridad (SQL injection)
- Incluyen método para ejecutar la construcción final
- Piden ejemplos de uso complejos

### ❌ Prompts a evitar
- "Crea un builder genérico" (sin contexto específico)
- No mencionar method chaining
- Olvidar validaciones de datos
- No considerar casos edge
- Pedir builder demasiado complejo en un prompt
- No especificar cómo se usará el resultado construido