<?php

declare(strict_types=1);

namespace DesignPatterns\Builder;

class QueryBuilder
{
    private array $select = [];
    private ?string $from = null;
    private array $joins = [];
    private array $where = [];
    private array $bindings = [];
    private array $groupBy = [];
    private array $having = [];
    private array $orderBy = [];
    private ?int $limit = null;
    private ?int $offset = null;

    public function select(string ...$columns): self
    {
        $this->select = array_merge($this->select, $columns);
        return $this;
    }

    public function from(string $table): self
    {
        $this->from = $table;
        return $this;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        $placeholder = $this->createPlaceholder($column);
        $this->where[] = sprintf('%s %s %s', $column, $operator, $placeholder);
        $this->bindings[$placeholder] = $value;
        return $this;
    }

    public function join(string $table, string $on): self
    {
        $this->joins[] = sprintf('INNER JOIN %s ON %s', $table, $on);
        return $this;
    }

    public function groupBy(string ...$columns): self
    {
        $this->groupBy = array_merge($this->groupBy, $columns);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy[] = sprintf('%s %s', $column, strtoupper($direction));
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function toSql(): string
    {
        if ($this->from === null) {
            throw new \RuntimeException('FROM clause is required');
        }

        $sql = 'SELECT ';
        $sql .= empty($this->select) ? '*' : implode(', ', $this->select);
        $sql .= sprintf(' FROM %s', $this->from);

        if (!empty($this->joins)) {
            $sql .= ' ' . implode(' ', $this->joins);
        }

        if (!empty($this->where)) {
            $sql .= ' WHERE ' . implode(' AND ', $this->where);
        }

        if (!empty($this->groupBy)) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBy);
        }

        if (!empty($this->orderBy)) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderBy);
        }

        if ($this->limit !== null) {
            $sql .= sprintf(' LIMIT %d', $this->limit);
        }

        if ($this->offset !== null) {
            $sql .= sprintf(' OFFSET %d', $this->offset);
        }

        return $sql;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function execute(\PDO $pdo): array
    {
        $stmt = $pdo->prepare($this->toSql());
        $stmt->execute($this->bindings);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    private function createPlaceholder(string $column): string
    {
        static $counter = 0;
        return sprintf(':%s_%d', str_replace('.', '_', $column), ++$counter);
    }
}
