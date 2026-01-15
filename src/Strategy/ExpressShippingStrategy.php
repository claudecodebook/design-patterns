<?php

namespace DesignPatterns\Strategy;

/**
 * Estrategia de envío express
 */
class ExpressShippingStrategy implements ShippingStrategyInterface
{
    private const MULTIPLIER = 1.5;
    private const FIXED_FEE = 10.00;

    public function __construct(
        private readonly float $baseRate = 5.00
    ) {
    }

    public function calculate(float $basePrice, array $options = []): float
    {
        $weight = $options['weight'] ?? 1.0;
        $baseCost = $this->baseRate * $weight;

        return ($baseCost * self::MULTIPLIER) + self::FIXED_FEE;
    }

    public function getName(): string
    {
        return 'Envío Express';
    }

    public function isAvailable(array $options): bool
    {
        // Express solo disponible para entregas nacionales
        return !isset($options['country']) || $options['country'] === 'ES';
    }
}
