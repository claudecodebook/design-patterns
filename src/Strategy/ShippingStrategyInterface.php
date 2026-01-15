<?php

declare(strict_types=1);

namespace DesignPatterns\Strategy;

/**
 * Interfaz para estrategias de cálculo de envío
 */
interface ShippingStrategyInterface
{
    /**
     * Calcula el costo de envío
     *
     * @param float $basePrice Precio base del producto
     * @param array<string, mixed> $options Opciones adicionales (peso, destino, etc.)
     * @return float Costo total de envío
     */
    public function calculate(float $basePrice, array $options = []): float;

    /**
     * Obtiene el nombre descriptivo de la estrategia
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Valida si la estrategia está disponible para las opciones dadas
     *
     * @param array<string, mixed> $options
     * @return bool
     */
    public function isAvailable(array $options): bool;
}