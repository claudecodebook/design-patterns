<?php

namespace DesignPatterns\Strategy;

/**
 * Estrategia de envío internacional
 */
class InternationalShippingStrategy implements ShippingStrategyInterface
{
    private const MULTIPLIER = 2.0;

    /** @var array<string, float> Tarifas por zona */
    private const ZONE_FEES = [
        'EU' => 15.00,
        'AMERICA' => 30.00,
        'ASIA' => 45.00,
        'OTHER' => 50.00,
    ];

    public function __construct(
        private readonly float $baseRate = 5.00
    ) {
    }

    public function calculate(float $basePrice, array $options = []): float
    {
        $weight = $options['weight'] ?? 1.0;
        $zone = $options['zone'] ?? 'OTHER';

        $baseCost = $this->baseRate * $weight;
        $zoneFee = self::ZONE_FEES[$zone] ?? self::ZONE_FEES['OTHER'];

        return ($baseCost * self::MULTIPLIER) + $zoneFee;
    }

    public function getName(): string
    {
        return 'Envío Internacional';
    }

    public function isAvailable(array $options): bool
    {
        return isset($options['country']) && $options['country'] !== 'ES';
    }
}
