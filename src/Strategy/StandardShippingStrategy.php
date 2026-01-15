<?php

namespace DesignPatterns\Strategy;

/**
 * Estrategia de envío estándar
 */
class StandardShippingStrategy implements ShippingStrategyInterface
{
    public function __construct(
        private readonly float $baseRate = 5.00
    ) {
    }

    public function calculate(float $basePrice, array $options = []): float
    {
        $weight = $options['weight'] ?? 1.0;
        return $this->baseRate * $weight;
    }

    public function getName(): string
    {
        return 'Envío Estándar';
    }

    public function isAvailable(array $options): bool
    {
        return true; // Siempre disponible
    }
}
