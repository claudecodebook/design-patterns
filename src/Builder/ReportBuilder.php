<?php

declare(strict_types=1);

namespace DesignPatterns\Builder;

/**
 * Builder para construir reportes de forma fluida
 *
 * Ejemplo de patrón Builder aplicado a la construcción de reportes
 */
class ReportBuilder
{
    private ?string $title = null;
    private ?string $description = null;
    private array $sections = [];
    private array $data = [];
    private string $format = 'pdf';
    private array $filters = [];
    private ?string $dateFrom = null;
    private ?string $dateTo = null;
    private array $columns = [];
    private string $orientation = 'portrait'; // portrait o landscape
    private bool $includeChart = false;
    private string $chartType = 'bar';

    /**
     * Establece el título del reporte
     */
    public function title(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Establece la descripción del reporte
     */
    public function description(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    /**
     * Añade una sección al reporte
     */
    public function addSection(string $title, string $content): self
    {
        $this->sections[] = [
            'title' => $title,
            'content' => $content,
        ];
        return $this;
    }

    /**
     * Establece los datos del reporte
     */
    public function withData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    /**
     * Establece el formato de salida
     */
    public function format(string $format): self
    {
        $validFormats = ['pdf', 'excel', 'csv', 'html'];
        if (!in_array($format, $validFormats)) {
            throw new \InvalidArgumentException(
                sprintf('Invalid format. Valid formats: %s', implode(', ', $validFormats))
            );
        }
        $this->format = $format;
        return $this;
    }

    /**
     * Añade un filtro al reporte
     */
    public function addFilter(string $field, string $operator, mixed $value): self
    {
        $this->filters[] = [
            'field' => $field,
            'operator' => $operator,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Establece el rango de fechas del reporte
     */
    public function dateRange(string $from, string $to): self
    {
        $this->dateFrom = $from;
        $this->dateTo = $to;
        return $this;
    }

    /**
     * Establece las columnas a mostrar en el reporte
     */
    public function columns(string ...$columns): self
    {
        $this->columns = array_merge($this->columns, $columns);
        return $this;
    }

    /**
     * Establece la orientación del reporte
     */
    public function orientation(string $orientation): self
    {
        if (!in_array($orientation, ['portrait', 'landscape'])) {
            throw new \InvalidArgumentException('Orientation must be portrait or landscape');
        }
        $this->orientation = $orientation;
        return $this;
    }

    /**
     * Incluye un gráfico en el reporte
     */
    public function includeChart(string $type = 'bar'): self
    {
        $validTypes = ['bar', 'line', 'pie', 'donut'];
        if (!in_array($type, $validTypes)) {
            throw new \InvalidArgumentException(
                sprintf('Invalid chart type. Valid types: %s', implode(', ', $validTypes))
            );
        }
        $this->includeChart = true;
        $this->chartType = $type;
        return $this;
    }

    /**
     * Valida que el reporte esté completo
     */
    private function validate(): void
    {
        if ($this->title === null) {
            throw new \RuntimeException('Report title is required');
        }

        if (empty($this->data) && empty($this->sections)) {
            throw new \RuntimeException('Report must have either data or sections');
        }
    }

    /**
     * Construye el array de configuración del reporte
     */
    public function build(): array
    {
        $this->validate();

        return [
            'title' => $this->title,
            'description' => $this->description,
            'sections' => $this->sections,
            'data' => $this->data,
            'format' => $this->format,
            'filters' => $this->filters,
            'dateRange' => [
                'from' => $this->dateFrom,
                'to' => $this->dateTo,
            ],
            'columns' => $this->columns,
            'orientation' => $this->orientation,
            'chart' => $this->includeChart ? [
                'type' => $this->chartType,
            ] : null,
        ];
    }

    /**
     * Genera el reporte (simulado para demostración)
     */
    public function generate(): string
    {
        $report = $this->build();

        echo "[REPORT BUILDER] Generando reporte...\n";
        echo "  Titulo: {$report['title']}\n";

        if ($report['description']) {
            echo "  Descripcion: {$report['description']}\n";
        }

        echo "  Formato: {$report['format']}\n";
        echo "  Orientacion: {$report['orientation']}\n";

        if ($report['dateRange']['from'] && $report['dateRange']['to']) {
            echo "  Rango: {$report['dateRange']['from']} - {$report['dateRange']['to']}\n";
        }

        if (!empty($report['sections'])) {
            echo "  Secciones: " . count($report['sections']) . "\n";
        }

        if (!empty($report['data'])) {
            echo "  Registros de datos: " . count($report['data']) . "\n";
        }

        if (!empty($report['columns'])) {
            echo "  Columnas: " . implode(', ', $report['columns']) . "\n";
        }

        if (!empty($report['filters'])) {
            echo "  Filtros aplicados: " . count($report['filters']) . "\n";
        }

        if ($report['chart']) {
            echo "  Grafico: {$report['chart']['type']}\n";
        }

        $fileName = sprintf('report_%s.%s', date('Y-m-d_His'), $report['format']);
        echo "[REPORT BUILDER] Reporte generado: {$fileName}\n";

        return $fileName;
    }

    /**
     * Resetea el builder para construir un nuevo reporte
     */
    public function reset(): self
    {
        $this->title = null;
        $this->description = null;
        $this->sections = [];
        $this->data = [];
        $this->format = 'pdf';
        $this->filters = [];
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->columns = [];
        $this->orientation = 'portrait';
        $this->includeChart = false;
        $this->chartType = 'bar';

        return $this;
    }
}
