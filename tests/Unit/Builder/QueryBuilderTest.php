<?php

namespace DesignPatterns\Tests\Unit\Builder;

use DesignPatterns\Builder\QueryBuilder;
use PHPUnit\Framework\TestCase;

/**
 * Test unitario para demostrar el patrón Builder
 *
 * Este test ilustra los conceptos clave del Builder Pattern:
 * 1. Fluent Interface (method chaining)
 * 2. Construcción paso a paso de objetos complejos
 * 3. Validación durante la construcción
 * 4. Separación entre construcción y representación
 * 5. Seguridad con prepared statements
 */
class QueryBuilderTest extends TestCase
{
    /**
     * @test
     * Verifica que se puede construir una query simple con SELECT y FROM
     */
    public function it_builds_simple_select_query(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('id', 'name', 'email')
            ->from('users');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('SELECT id, name, email', $sql);
        $this->assertStringContainsString('FROM users', $sql);
    }

    /**
     * @test
     * Verifica que SELECT sin columnas usa *
     */
    public function it_defaults_to_select_all_when_no_columns_specified(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())->from('users');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('SELECT *', $sql);
        $this->assertStringContainsString('FROM users', $sql);
    }

    /**
     * @test
     * Verifica que lanza excepción si falta la cláusula FROM
     */
    public function it_throws_exception_when_from_clause_is_missing(): void
    {
        // Arrange
        $query = (new QueryBuilder())->select('id', 'name');

        // Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('FROM clause is required');

        // Act
        $query->toSql();
    }

    /**
     * @test
     * Verifica que se pueden agregar condiciones WHERE con prepared statements
     */
    public function it_adds_where_conditions_with_prepared_statements(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->where('status', '=', 'active')
            ->where('age', '>', 18);

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('WHERE', $sql);
        $this->assertStringContainsString('status = :status_', $sql);
        $this->assertStringContainsString('age > :age_', $sql);
        $this->assertStringContainsString('AND', $sql);

        // Verificar bindings
        $bindings = $query->getBindings();
        $this->assertCount(2, $bindings, 'Debería haber 2 bindings');
        $this->assertContains('active', $bindings);
        $this->assertContains(18, $bindings);
    }

    /**
     * @test
     * Verifica que múltiples WHERE se unen con AND
     */
    public function it_joins_multiple_where_conditions_with_and(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->from('products')
            ->where('category', '=', 'electronics')
            ->where('price', '<', 1000)
            ->where('stock', '>', 0);

        // Assert
        $sql = $query->toSql();
        $andCount = substr_count($sql, 'AND');
        $this->assertEquals(2, $andCount, 'Debería haber 2 ANDs para unir 3 condiciones');
    }

    /**
     * @test
     * Verifica que se pueden hacer JOINs entre tablas
     */
    public function it_supports_inner_joins(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('users.name', 'orders.total')
            ->from('users')
            ->join('orders', 'orders.user_id = users.id');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('INNER JOIN orders ON orders.user_id = users.id', $sql);
    }

    /**
     * @test
     * Verifica que se pueden hacer múltiples JOINs
     */
    public function it_supports_multiple_joins(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->join('orders', 'orders.user_id = users.id')
            ->join('products', 'products.id = orders.product_id');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('INNER JOIN orders', $sql);
        $this->assertStringContainsString('INNER JOIN products', $sql);
    }

    /**
     * @test
     * Verifica que se puede usar GROUP BY
     */
    public function it_supports_group_by(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('category', 'COUNT(*) as total')
            ->from('products')
            ->groupBy('category');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('GROUP BY category', $sql);
    }

    /**
     * @test
     * Verifica que se puede usar GROUP BY con múltiples columnas
     */
    public function it_supports_group_by_with_multiple_columns(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('sales')
            ->groupBy('year', 'month', 'category');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('GROUP BY year, month, category', $sql);
    }

    /**
     * @test
     * Verifica que se puede usar ORDER BY
     */
    public function it_supports_order_by(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->orderBy('name', 'ASC');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('ORDER BY name ASC', $sql);
    }

    /**
     * @test
     * Verifica que ORDER BY por defecto usa ASC
     */
    public function it_defaults_order_by_to_asc(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->orderBy('name'); // Sin especificar dirección

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('ORDER BY name ASC', $sql);
    }

    /**
     * @test
     * Verifica que se pueden usar múltiples ORDER BY
     */
    public function it_supports_multiple_order_by(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->orderBy('status', 'DESC')
            ->orderBy('name', 'ASC');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('ORDER BY status DESC, name ASC', $sql);
    }

    /**
     * @test
     * Verifica que se puede usar LIMIT
     */
    public function it_supports_limit(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->limit(10);

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('LIMIT 10', $sql);
    }

    /**
     * @test
     * Verifica que se puede usar OFFSET
     */
    public function it_supports_offset(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->limit(10)
            ->offset(20);

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('LIMIT 10', $sql);
        $this->assertStringContainsString('OFFSET 20', $sql);
    }

    /**
     * @test
     * Verifica que la construcción es fluida (method chaining)
     */
    public function it_supports_fluent_interface(): void
    {
        // Arrange & Act: Toda la construcción en una sola expresión fluida
        $query = (new QueryBuilder())
            ->select('id', 'name')
            ->from('users')
            ->where('status', '=', 'active')
            ->orderBy('name')
            ->limit(5);

        // Assert: Debe funcionar sin errores
        $sql = $query->toSql();
        $this->assertNotEmpty($sql);
    }

    /**
     * @test
     * Verifica que se construye una query SQL compleja correctamente
     */
    public function it_builds_complex_query_correctly(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('users.id', 'users.name', 'COUNT(orders.id) as order_count')
            ->from('users')
            ->join('orders', 'orders.user_id = users.id')
            ->where('users.status', '=', 'active')
            ->where('orders.total', '>', 100)
            ->groupBy('users.id')
            ->orderBy('order_count', 'DESC')
            ->limit(10)
            ->offset(0);

        // Assert
        $sql = $query->toSql();

        // Verificar que contiene todas las cláusulas
        $this->assertStringContainsString('SELECT users.id, users.name, COUNT(orders.id) as order_count', $sql);
        $this->assertStringContainsString('FROM users', $sql);
        $this->assertStringContainsString('INNER JOIN orders', $sql);
        $this->assertStringContainsString('WHERE', $sql);
        $this->assertStringContainsString('GROUP BY users.id', $sql);
        $this->assertStringContainsString('ORDER BY order_count DESC', $sql);
        $this->assertStringContainsString('LIMIT 10', $sql);
        $this->assertStringContainsString('OFFSET 0', $sql);
    }

    /**
     * @test
     * Verifica que los placeholders son únicos para evitar colisiones
     */
    public function it_creates_unique_placeholders_for_bindings(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->from('users')
            ->where('status', '=', 'active')
            ->where('status', '!=', 'deleted'); // Mismo campo, diferente condición

        // Assert
        $bindings = $query->getBindings();
        $keys = array_keys($bindings);

        // Debe haber 2 placeholders diferentes aunque el campo sea el mismo
        $this->assertCount(2, $keys);
        $this->assertNotEquals($keys[0], $keys[1], 'Los placeholders deben ser únicos');
    }

    /**
     * @test
     * Verifica que getBindings retorna los parámetros correctamente
     */
    public function it_returns_correct_bindings(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->from('products')
            ->where('category', '=', 'electronics')
            ->where('price', '<', 1000)
            ->where('stock', '>', 5);

        // Assert
        $bindings = $query->getBindings();

        $this->assertCount(3, $bindings);
        $this->assertContains('electronics', $bindings);
        $this->assertContains(1000, $bindings);
        $this->assertContains(5, $bindings);
    }

    /**
     * @test
     * Verifica que se pueden agregar columnas SELECT incremental mente
     */
    public function it_allows_adding_columns_incrementally(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('id')
            ->select('name')
            ->select('email')
            ->from('users');

        // Assert
        $sql = $query->toSql();
        $this->assertStringContainsString('SELECT id, name, email', $sql);
    }

    /**
     * @test
     * Verifica que el orden de las cláusulas SQL es correcto
     */
    public function it_generates_sql_clauses_in_correct_order(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->select('*')
            ->from('users')
            ->join('orders', 'orders.user_id = users.id')
            ->where('status', '=', 'active')
            ->groupBy('user_id')
            ->orderBy('name')
            ->limit(10)
            ->offset(5);

        $sql = $query->toSql();

        // Assert: Verificar el orden SQL correcto
        $selectPos = strpos($sql, 'SELECT');
        $fromPos = strpos($sql, 'FROM');
        $joinPos = strpos($sql, 'JOIN');
        $wherePos = strpos($sql, 'WHERE');
        $groupPos = strpos($sql, 'GROUP BY');
        $orderPos = strpos($sql, 'ORDER BY');
        $limitPos = strpos($sql, 'LIMIT');
        $offsetPos = strpos($sql, 'OFFSET');

        // Verificar que cada cláusula aparece después de la anterior
        $this->assertLessThan($fromPos, $selectPos);
        $this->assertLessThan($joinPos, $fromPos);
        $this->assertLessThan($wherePos, $joinPos);
        $this->assertLessThan($groupPos, $wherePos);
        $this->assertLessThan($orderPos, $groupPos);
        $this->assertLessThan($limitPos, $orderPos);
        $this->assertLessThan($offsetPos, $limitPos);
    }

    /**
     * @test
     * Verifica que se manejan correctamente los nombres de columnas con puntos (tabla.columna)
     */
    public function it_handles_column_names_with_dots_in_placeholders(): void
    {
        // Arrange & Act
        $query = (new QueryBuilder())
            ->from('users')
            ->where('users.status', '=', 'active');

        // Assert
        $sql = $query->toSql();
        $bindings = $query->getBindings();

        // Los puntos en nombres de columna deben ser reemplazados por guiones bajos en placeholders
        $this->assertStringContainsString(':users_status_', $sql);
        $this->assertContains('active', $bindings);
    }
}
